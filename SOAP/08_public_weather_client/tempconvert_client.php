<?php
// Fallback demo: W3Schools TempConvert SOAP service (reliable).
$wsdl = "https://www.w3schools.com/xml/tempconvert.asmx?WSDL";
$client = new SoapClient($wsdl);
$celsius = isset($_GET['c']) ? $_GET['c'] : '37';
$res = $client->CelsiusToFahrenheit(['Celsius' => $celsius]);
header('Content-Type: application/json');
echo json_encode(['Celsius' => $celsius, 'Fahrenheit' => $res->CelsiusToFahrenheitResult]);
