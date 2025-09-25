<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); echo json_encode(['error'=>'POST only']); exit; }
$input = json_decode(file_get_contents('php://input'), true);
$a = isset($input['a']) ? $input['a'] : ($_POST['a'] ?? null);
$b = isset($input['b']) ? $input['b'] : ($_POST['b'] ?? null);
if (!is_numeric($a) || !is_numeric($b)) { http_response_code(400); echo json_encode(['error'=>'a and b (numeric) required']); exit; }
echo json_encode(['sum'=> (float)$a + (float)$b ]);
