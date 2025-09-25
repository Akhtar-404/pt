<?php
$options = [
    'location' => 'http://localhost/ws_all_practicals/SOAP/01_city_temperature/server.php',
    'uri'      => 'http://localhost/soap01',
];
$client = new SoapClient(null, $options);
$city = isset($_GET['city']) ? $_GET['city'] : 'Mumbai';
$result = $client->getTemperature($city);
echo "Response from SOAP service: " . htmlspecialchars($result);
