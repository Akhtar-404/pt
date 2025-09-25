<?php
$options = [
    'location' => 'http://localhost/ws_all_practicals/SOAP/03b_currency_dynamic/server.php',
    'uri'      => 'http://localhost/soap03b'
];
$client = new SoapClient(null, $options);
echo "6 EUR to INR = " . htmlspecialchars($client->convertCurrency('EUR','INR', 6));
