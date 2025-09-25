<?php
header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'GET':
        echo json_encode(['method'=>'GET','params'=>$_GET]);
        break;
    case 'POST':
        $body = file_get_contents('php://input');
        $json = json_decode($body, true);
        if (is_array($json)) {
            echo json_encode(['method'=>'POST','json'=>$json]);
        } else {
            echo json_encode(['method'=>'POST','form'=>$_POST, 'raw'=>$body]);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error'=>'Use GET or POST only']);
}
