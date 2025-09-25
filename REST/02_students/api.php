<?php
header('Content-Type: application/json');
$students = [
    ['id'=>1,'name'=>'Alice','marks'=>85],
    ['id'=>2,'name'=>'Bob','marks'=>72],
    ['id'=>3,'name'=>'Carol','marks'=>91],
    ['id'=>4,'name'=>'Dave','marks'=>63],
];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
if ($_SERVER['REQUEST_METHOD']==='GET') {
    if ($id) {
        foreach($students as $s){ if($s['id']===$id){ echo json_encode($s); exit; } }
        http_response_code(404); echo json_encode(['error'=>'Student not found']);
    } else {
        echo json_encode($students);
    }
} else {
    http_response_code(405);
    echo json_encode(['error'=>'Only GET supported']);
}
