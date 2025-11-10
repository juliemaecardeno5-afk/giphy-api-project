<?php
require_once '../config/constants.php';
require_once '../includes/auth.php';
require_once '../includes/favorites.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$favorites = new Favorites();

// Get user stats
$favorites_count = count($favorites->getUserFavorites($_SESSION['user_id']));
$search_history = $favorites->getSearchHistory($_SESSION['user_id']);
$searches_count = count($search_history);

// Calculate account age in days
$database = new Database();
$conn = $database->getConnection();
$query = "SELECT created_at FROM users WHERE id = :user_id";
$stmt = $conn->prepare($query);
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);

$account_age = floor((time() - strtotime($user_data['created_at'])) / (60 * 60 * 24));

echo json_encode([
    'success' => true,
    'user' => [
        'username' => $_SESSION['username'],
        'created_at' => $user_data['created_at']
    ],
    'stats' => [
        'favorites_count' => $favorites_count,
        'searches_count' => $searches_count,
        'account_age' => $account_age
    ],
    'search_history' => $search_history
]);
?>