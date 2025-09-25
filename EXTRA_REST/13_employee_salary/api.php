<?php
header('Content-Type: application/json');
$employees = [
  1 => ['id'=>1,'name'=>'Anita','salary'=>55000],
  2 => ['id'=>2,'name'=>'Rahul','salary'=>62000],
  3 => ['id'=>3,'name'=>'Meera','salary'=>48000],
];
$id = isset($_GET['id']) ? intval($_GET['id']) : 1;
if (isset($employees[$id])) echo json_encode(['id'=>$id,'salary'=>$employees[$id]['salary']]);
else { http_response_code(404); echo json_encode(['error'=>'Employee not found']); }
