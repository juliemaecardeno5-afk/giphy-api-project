<?php
require_once '../config/constants.php';
require_once '../includes/auth.php';
require_once '../includes/favorites.php';
require_once '../includes/giphy.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$favorites = new Favorites();
$giphy = new GiphyAPI(GIPHY_API_KEY);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get user favorites
    $user_favorites = $favorites->getUserFavorites($_SESSION['user_id']);
    echo json_encode(['success' => true, 'favorites' => $user_favorites]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    $gif_id = $input['gif_id'] ?? '';
    
    if (empty($gif_id)) {
        echo json_encode(['success' => false, 'message' => 'GIF ID required']);
        exit;
    }
    
    if ($action === 'add') {
        // Get GIF data from GIPHY API
        $gif_data = $giphy->getById($gif_id);
        
        if (isset($gif_data['data'])) {
            $result = $favorites->addFavorite($_SESSION['user_id'], $gif_id, $gif_data['data']);
            echo json_encode(['success' => $result, 'message' => 'Added to favorites']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to get GIF data']);
        }
    } elseif ($action === 'remove') {
        $result = $favorites->removeFavorite($_SESSION['user_id'], $gif_id);
        echo json_encode(['success' => $result, 'message' => 'Removed from favorites']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}
?>