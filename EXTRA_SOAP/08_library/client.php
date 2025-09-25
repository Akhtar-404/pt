<?php
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/08_library/server.php',
    'uri'=>'http://localhost/esoap08'
];
$client = new SoapClient(null, $options);
header('Content-Type: application/json');
echo json_encode($client->getBook(isset($_GET['id'])?$_GET['id']:101));
