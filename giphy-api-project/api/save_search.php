<?php
require_once '../config/constants.php';
require_once '../includes/auth.php';
require_once '../includes/favorites.php';

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $query = $input['query'] ?? '';
    
    if (!empty($query)) {
        $favorites = new Favorites();
        $favorites->saveSearch($_SESSION['user_id'], $query);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Query required']);
    }
    exit;
}
?>