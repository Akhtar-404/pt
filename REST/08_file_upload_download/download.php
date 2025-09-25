<?php
$dir = __DIR__ . '/files';
$name = isset($_GET['name']) ? basename($_GET['name']) : '';
$path = $dir . '/' . $name;
if (!$name || !is_file($path)) { http_response_code(404); echo "File not found"; exit; }
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.basename($path).'"');
header('Content-Length: ' . filesize($path));
readfile($path);
