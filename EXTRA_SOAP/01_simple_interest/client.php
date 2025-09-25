<?php
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/01_simple_interest/server.php',
    'uri'=>'http://localhost/esoap01'
];
$client = new SoapClient(null, $options);
echo "SI(Principal=1000, Rate=5, Time=2) = " . htmlspecialchars($client->simpleInterest(1000,5,2));
