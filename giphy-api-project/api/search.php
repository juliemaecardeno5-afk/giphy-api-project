<?php
require_once '../config/constants.php';
require_once '../includes/giphy.php';

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: " . BASE_URL);
header("Access-Control-Allow-Methods: GET");

// Validate and sanitize input
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$limit = isset($_GET['limit']) ? min(intval($_GET['limit']), 50) : 25;

if (empty($query)) {
    http_response_code(400);
    echo json_encode(['error' => 'Query parameter is required']);
    exit;
}

try {
    $giphy = new GiphyAPI(GIPHY_API_KEY);
    $result = $giphy->search($query, $limit);
    
    if (isset($result['data'])) {
        echo json_encode($result);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'API request failed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}
?>