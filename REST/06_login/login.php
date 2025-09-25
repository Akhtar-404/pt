<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error'=>'POST only']); exit;
}
$users = ['admin'=>'admin123','alice'=>'secret','bob'=>'hunter2'];
$input = json_decode(file_get_contents('php://input'), true);
$username = $input['username'] ?? ($_POST['username'] ?? '');
$password = $input['password'] ?? ($_POST['password'] ?? '');
if (!$username || !$password) { http_response_code(400); echo json_encode(['error'=>'username and password required']); exit; }
if (isset($users[$username]) && $users[$username]===$password) {
    echo json_encode(['status'=>'ok','message'=>"Welcome $username"]);
} else {
    http_response_code(401);
    echo json_encode(['status'=>'fail','error'=>'Invalid credentials']);
}
