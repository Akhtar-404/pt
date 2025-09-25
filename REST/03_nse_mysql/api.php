<?php
header("Content-Type: application/json");

$host="localhost"; $user="root"; $pass=""; $db="stock_data";
$conn = new mysqli($host,$user,$pass,$db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error"=>"DB connection failed"]);
    exit;
}

$sql = "SELECT name, value FROM market_rates";
$result = $conn->query($sql);

$rates = [];
while($row = $result->fetch_assoc()){
    $rates[$row['name']] = (float)$row['value'];
}

echo json_encode($rates);

$conn->close();
?>
