<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $username = isset($_GET['username']) ? trim($_GET['username']) : '';
    if ($username !== '') {
        echo json_encode(['message' => "Welcome, $username!"]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Username parameter is missing']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Only GET requests are allowed']);
}
