<?php
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/04_datetime/server.php',
    'uri'=>'http://localhost/esoap04'
];
$client = new SoapClient(null, $options);
echo "Server time: " . htmlspecialchars($client->now());
