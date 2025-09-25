<?php
$options = [
    'location' => 'http://localhost/ws_all_practicals/SOAP/05_rectangle_area/server.php',
    'uri'      => 'http://localhost/soap05'
];
$client = new SoapClient(null, $options);
$L = isset($_GET['l']) ? $_GET['l'] : 10;
$W = isset($_GET['w']) ? $_GET['w'] : 4;
echo "Area of rectangle (L={$L}, W={$W}) = " . htmlspecialchars($client->getArea($L,$W));
