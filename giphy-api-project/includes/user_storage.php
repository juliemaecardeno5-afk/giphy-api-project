<?php
class UserStorage {
    private $storageFile = 'users.json';
    private $dataDir = __DIR__ . '/../data/';

    public function __construct() {
        // Create data directory if it doesn't exist
        if (!is_dir($this->dataDir)) {
            mkdir($this->dataDir, 0755, true);
        }
    }

    private function getFilePath() {
        return $this->dataDir . $this->storageFile;
    }

    private function loadUsers() {
        $file = $this->getFilePath();
        if (!file_exists($file)) {
            return [];
        }
        
        $json = file_get_contents($file);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private function saveUsers($users) {
        $file = $this->getFilePath();
        $json = json_encode($users, JSON_PRETTY_PRINT);
        return file_put_contents($file, $json) !== false;
    }

    public function userExists($username, $email) {
        $users = $this->loadUsers();
        
        foreach ($users as $user) {
            if ($user['username'] === $username || $user['email'] === $email) {
                return true;
            }
        }
        
        return false;
    }

    public function saveUser($userData) {
        $users = $this->loadUsers();
        $users[] = $userData;
        return $this->saveUsers($users);
    }

    public function getUserByUsername($username) {
        $users = $this->loadUsers();
        
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                return $user;
            }
        }
        
        return null;
    }

    public function getUserById($userId) {
        $users = $this->loadUsers();
        
        foreach ($users as $user) {
            if ($user['id'] === $userId) {
                return $user;
            }
        }
        
        return null;
    }

    public function getAllUsers() {
        return $this->loadUsers();
    }

    public function updateUser($userId, $userData) {
        $users = $this->loadUsers();
        
        foreach ($users as &$user) {
            if ($user['id'] === $userId) {
                $user = array_merge($user, $userData);
                return $this->saveUsers($users);
            }
        }
        
        return false;
    }

    public function deleteUser($userId) {
        $users = $this->loadUsers();
        
        foreach ($users as $key => $user) {
            if ($user['id'] === $userId) {
                unset($users[$key]);
                return $this->saveUsers(array_values($users));
            }
        }
        
        return false;
    }
}
?>