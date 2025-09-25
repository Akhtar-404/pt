<?php
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/06_employee_details/server.php',
    'uri'=>'http://localhost/esoap06'
];
$client = new SoapClient(null, $options);
header('Content-Type: application/json');
echo json_encode($client->getEmployee(isset($_GET['id'])?$_GET['id']:1));
