<?php
require_once '../config/constants.php';
require_once '../includes/giphy.php';

header('Content-Type: application/json');

$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 25;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

$giphy = new GiphyAPI(GIPHY_API_KEY);
$result = $giphy->trending($limit, $offset);

echo json_encode($result);
?>