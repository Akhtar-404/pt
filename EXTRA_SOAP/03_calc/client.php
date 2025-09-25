<?php
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/03_calc/server.php',
    'uri'=>'http://localhost/esoap03'
];
$client = new SoapClient(null, $options);
echo "Add(10,5) = " . htmlspecialchars($client->add(10,5)) . "<br>";
echo "Sub(10,5) = " . htmlspecialchars($client->sub(10,5)) . "<br>";
echo "Mul(10,5) = " . htmlspecialchars($client->mul(10,5)) . "<br>";
echo "Div(10,5) = " . htmlspecialchars($client->div(10,5)) . "<br>";
