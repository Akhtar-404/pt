<?php
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/02_temp_c2f/server.php',
    'uri'=>'http://localhost/esoap02'
];
$client = new SoapClient(null, $options);
echo "37°C in Fahrenheit = " . htmlspecialchars($client->celsiusToFahrenheit(37));
