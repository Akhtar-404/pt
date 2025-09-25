<?php
header("Content-Type: application/json");
$host="localhost"; $user="root"; $pass=""; $db="stock_data";
$conn = new mysqli($host,$user,$pass,$db);
if ($conn->connect_error) { http_response_code(500); echo json_encode(["error"=>"DB connection failed"]); exit; }
$name = isset($_GET['name']) ? $_GET['name'] : 'NSE';
$stmt = $conn->prepare("SELECT value FROM market_rates WHERE name=?");
$stmt->bind_param("s",$name);
$stmt->execute();
$res = $stmt->get_result();
if($row=$res->fetch_assoc()) echo json_encode([$name => (float)$row['value']]);
else { http_response_code(404); echo json_encode(['error'=>'Rate not found']); }
$stmt->close(); $conn->close();
