<?php
$options = [
    'location'   => 'http://localhost/ws_all_practicals/SOAP/02_trace_xml/server.php',
    'uri'        => 'http://localhost/soap02',
    'trace'      => 1,
    'exceptions' => true
];
header('Content-Type: text/html; charset=utf-8');
try {
    $client = new SoapClient(null, $options);
    $result = $client->getTemperature("Chennai");
    echo "<p><strong>Response:</strong> " . htmlspecialchars($result) . "</p>";
    echo "<h3>SOAP Request XML</h3>";
    echo "<pre>" . htmlspecialchars($client->__getLastRequest()) . "</pre>";
    echo "<h3>SOAP Response XML</h3>";
    echo "<pre>" . htmlspecialchars($client->__getLastResponse()) . "</pre>";
} catch (SoapFault $e) {
    echo "SOAP Error: " . htmlspecialchars($e->getMessage());
}
