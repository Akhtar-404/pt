<?php
$options = [
    'location' => 'http://localhost/ws_all_practicals/SOAP/04_factorial/server.php',
    'uri'      => 'http://localhost/soap04'
];
$client = new SoapClient(null, $options);
$num = isset($_GET['n']) ? intval($_GET['n']) : 5;
echo "Factorial($num) = " . htmlspecialchars($client->getFactorial($num));
