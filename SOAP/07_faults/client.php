<?php
$options = [
    'location' => "http://localhost/ws_all_practicals/SOAP/07_faults/server.php",
    'uri'      => "http://localhost/soap07",
    'trace'    => 1,
];
$type = isset($_GET['type']) ? $_GET['type'] : 'OK';
try {
    $client = new SoapClient(null, $options);
    $result = $client->processRequest($type);
    echo "<strong>Response:</strong> " . htmlspecialchars($result);
    echo "<h3>SOAP Request</h3><pre>" . htmlspecialchars($client->__getLastRequest()) . "</pre>";
    echo "<h3>SOAP Response</h3><pre>" . htmlspecialchars($client->__getLastResponse()) . "</pre>";
} catch (SoapFault $fault) {
    echo "<strong>SOAP Fault:</strong><br>";
    echo "Code: " . htmlspecialchars($fault->faultcode) . "<br>";
    echo "String: " . htmlspecialchars($fault->faultstring) . "<br>";
}
