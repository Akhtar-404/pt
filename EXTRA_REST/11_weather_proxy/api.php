<?php
header('Content-Type: application/json');
$city = $_GET['city'] ?? '';
$appid = $_GET['appid'] ?? ''; // or hardcode your key
if (!$city || !$appid) { http_response_code(400); echo json_encode(['error'=>'city and appid required']); exit; }
$url = "https://api.openweathermap.org/data/2.5/weather?q=".urlencode($city)."&appid=".$appid."&units=metric";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$data = curl_exec($ch);
if ($data === false) { http_response_code(500); echo json_encode(['error'=>'curl failed']); exit; }
$resp = json_decode($data, true);
if (!isset($resp['main']['temp'])) { http_response_code(404); echo json_encode(['error'=>'city not found']); exit; }
echo json_encode(['city'=>$city,'temp'=>$resp['main']['temp'],'desc'=>$resp['weather'][0]['description'] ?? '']);
