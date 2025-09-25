<?php
header('Content-Type: application/json');
$dir = __DIR__ . '/files';
if (!is_dir($dir)) mkdir($dir, 0777, true);
if ($_SERVER['REQUEST_METHOD']!=='POST' || !isset($_FILES['file'])) { http_response_code(400); echo json_encode(['error'=>'Provide file']); exit; }
$filename = basename($_FILES['file']['name']);
$target = $dir . '/' . $filename;
if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
    echo json_encode(['message'=>'Uploaded','download_url'=>"download.php?name=" . urlencode($filename)]);
} else {
    http_response_code(500);
    echo json_encode(['error'=>'Upload failed']);
}
