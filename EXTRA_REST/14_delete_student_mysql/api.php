<?php
header('Content-Type: application/json');
$host="localhost"; $user="root"; $pass=""; $db="school";
$conn = new mysqli($host,$user,$pass,$db);
if ($conn->connect_error) { http_response_code(500); echo json_encode(['error'=>'DB connect failed']); exit; }
$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'DELETE') {
    // Support POST override from forms: ?_method=DELETE&id=..
    if ($method==='POST' && isset($_GET['_method']) && $_GET['_method']==='DELETE') {
        $id = intval($_POST['id'] ?? 0);
    } else {
        http_response_code(405); echo json_encode(['error'=>'DELETE only']); exit;
    }
} else {
    parse_str(file_get_contents('php://input'), $out);
    $id = intval($out['id'] ?? 0);
}
if ($id<=0) { http_response_code(400); echo json_encode(['error'=>'valid id required']); exit; }
$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("i", $id);
if($stmt->execute() && $stmt->affected_rows>0) echo json_encode(['status'=>'deleted','id'=>$id]);
else { http_response_code(404); echo json_encode(['error'=>'id not found']); }
$stmt->close(); $conn->close();
