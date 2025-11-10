<?php
require_once 'user_storage.php';

class Auth {
    private $user_storage;

    public function __construct() {
        $this->user_storage = new UserStorage();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register($username, $email, $password) {
        // Validation
        if (empty($username) || empty($email) || empty($password)) {
            return "All fields are required";
        }

        // Sanitize inputs
        $username = trim($username);
        $email = trim($email);
        $username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Invalid email format";
        }

        if (strlen($password) < 6) {
            return "Password must be at least 6 characters";
        }

        if (strlen($username) < 3 || strlen($username) > 20) {
            return "Username must be 3-20 characters";
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            return "Username can only contain letters, numbers, and underscores";
        }

        // Check if user exists
        if ($this->user_storage->userExists($username, $email)) {
            return "Username or email already exists";
        }

        // Create user
        $user_id = uniqid();
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $user_data = [
            'id' => $user_id,
            'username' => $username,
            'email' => $email,
            'password' => $hashed_password,
            'created_at' => date('Y-m-d H:i:s'),
            'last_login' => date('Y-m-d H:i:s')
        ];

        // Save user to persistent storage
        if ($this->user_storage->saveUser($user_data)) {
            // Auto-login
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true;
            $_SESSION['login_time'] = time();
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
            
            // Update last login
            $this->user_storage->updateUser($user_id, ['last_login' => date('Y-m-d H:i:s')]);
            
            return true;
        }

        return "Registration failed";
    }

    public function login($username, $password) {
        // Rate limiting check
        if (!$this->checkRateLimit($username)) {
            return "Too many login attempts. Please try again in 15 minutes.";
        }

        // Sanitize username
        $username = trim($username);
        $username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');

        // Find user
        $user = $this->user_storage->getUserByUsername($username);
        
        if (!$user) {
            $this->logFailedAttempt($username);
            return "User not found";
        }

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['logged_in'] = true;
            $_SESSION['login_time'] = time();
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
            
            // Update last login
            $this->user_storage->updateUser($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
            
            // Clear failed attempts
            $this->clearFailedAttempts($username);
            
            return true;
        } else {
            $this->logFailedAttempt($username);
            return "Invalid password";
        }
    }

    public function isLoggedIn() {
        if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
            return false;
        }

        // Session timeout (30 minutes)
        if (time() - $_SESSION['login_time'] > 1800) {
            $this->logout();
            return false;
        }

        // User agent check (prevent session hijacking)
        if (!isset($_SESSION['user_agent']) || $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
            $this->logout();
            return false;
        }

        // Verify user still exists in storage
        $user = $this->user_storage->getUserById($_SESSION['user_id']);
        if (!$user) {
            $this->logout();
            return false;
        }

        // Update login time for active session (extend session)
        $_SESSION['login_time'] = time();

        return true;
    }

    public function logout() {
        // Clear all session variables
        $_SESSION = array();

        // Delete session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destroy session
        session_destroy();
        
        return true;
    }

    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return $this->user_storage->getUserById($_SESSION['user_id']);
    }

    // Rate limiting functions
    private function checkRateLimit($username) {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }

        $attempts = $_SESSION['login_attempts'][$username] ?? [];
        $now = time();
        
        // Remove attempts older than 15 minutes
        $attempts = array_filter($attempts, function($time) use ($now) {
            return $now - $time < 900;
        });

        // Check if too many attempts
        if (count($attempts) >= 5) {
            return false;
        }

        $_SESSION['login_attempts'][$username] = $attempts;
        return true;
    }

    private function logFailedAttempt($username) {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = [];
        }

        if (!isset($_SESSION['login_attempts'][$username])) {
            $_SESSION['login_attempts'][$username] = [];
        }

        $_SESSION['login_attempts'][$username][] = time();
    }

    private function clearFailedAttempts($username) {
        if (isset($_SESSION['login_attempts'][$username])) {
            unset($_SESSION['login_attempts'][$username]);
        }
    }
}
?>