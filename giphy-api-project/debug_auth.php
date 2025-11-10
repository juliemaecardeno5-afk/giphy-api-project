<?php
session_start();
require_once 'config/constants.php';
require_once 'includes/auth.php';

$auth = new Auth();

echo "<h1>Authentication Debug</h1>";

// Check if users array exists
echo "<h3>Session Users:</h3>";
echo "<pre>" . print_r($_SESSION['users'] ?? 'NO USERS FOUND', true) . "</pre>";

// Test password hashing
echo "<h3>Password Hashing Test:</h3>";
$test_password = "TestPass123!";
$hashed = password_hash($test_password, PASSWORD_DEFAULT);
echo "Original: " . $test_password . "<br>";
echo "Hashed: " . $hashed . "<br>";
echo "Verify: " . (password_verify($test_password, $hashed) ? 'SUCCESS' : 'FAILED') . "<br>";

// Check CSRF token
echo "<h3>CSRF Token:</h3>";
echo $_SESSION['csrf_token'] ?? 'NOT SET';
?>