<?php
// Generic pattern to consume any SOAP (non-WSDL) service you've hosted locally
$options = [
    'location'=>'http://localhost/ws_all_practicals/EXTRA_SOAP/03_calc/server.php',
    'uri'=>'http://localhost/esoap03',
    'trace'=>1
];
$client = new SoapClient(null, $options);
$result = $client->add(2,3);
header('Content-Type: text/plain');
echo "2 + 3 = $result\n\n";
echo "Last Request:\n" . $client->__getLastRequest() . "\n\n";
echo "Last Response:\n" . $client->__getLastResponse();
