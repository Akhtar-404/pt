<?php
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/07_fibonacci/server.php',
    'uri'=>'http://localhost/esoap07'
];
$client = new SoapClient(null, $options);
header('Content-Type: application/json');
echo json_encode($client->generate(isset($_GET['n'])?$_GET['n']:10));
