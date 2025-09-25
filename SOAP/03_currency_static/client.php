<?php
$options = [
    'location' => 'http://localhost/ws_all_practicals/SOAP/03_currency_static/server.php',
    'uri'      => 'http://localhost/soap03'
];
$client = new SoapClient(null, $options);
echo "6 USD to INR = " . htmlspecialchars($client->convertCurrency('USD','INR', 6));
