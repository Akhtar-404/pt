<?php
header('Content-Type: application/json');
$type = $_GET['type'] ?? '200';
if ($type==='404') {
    http_response_code(404);
    echo json_encode(['error'=>'Not Found']);
} elseif ($type==='500') {
    http_response_code(500);
    echo json_encode(['error'=>'Internal Server Error']);
} else {
    http_response_code(200);
    echo json_encode(['message'=>'OK']);
}
