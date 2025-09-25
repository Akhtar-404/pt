<?php
header('Content-Type: application/json');
$host="localhost"; $user="root"; $pass=""; $db="school";
$conn = new mysqli($host,$user,$pass,$db);
if ($conn->connect_error) { http_response_code(500); echo json_encode(['error'=>'DB connect failed']); exit; }
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); echo json_encode(['error'=>'POST only']); exit; }
$input = json_decode(file_get_contents('php://input'), true);
$name = $input['name'] ?? ($_POST['name'] ?? '');
$marks = $input['marks'] ?? ($_POST['marks'] ?? '');
if (!$name || $marks==='') { http_response_code(400); echo json_encode(['error'=>'name and marks required']); exit; }
$stmt = $conn->prepare("INSERT INTO students (name, marks) VALUES (?,?)");
$stmt->bind_param("si", $name, $marks);
if($stmt->execute()){
    echo json_encode(['status'=>'ok','id'=>$stmt->insert_id]);
}else{
    http_response_code(500); echo json_encode(['error'=>'insert failed']);
}
$stmt->close(); $conn->close();
