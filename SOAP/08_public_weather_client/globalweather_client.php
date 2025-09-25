<?php
// NOTE: Many legacy public SOAP weather services are unreliable.
// Try WebServiceX GlobalWeather first; if it fails, use TempConvert demo client.
$wsdl = "http://www.webservicex.com/globalweather.asmx?WSDL"; // may be down
header('Content-Type: text/plain; charset=utf-8');
try {
    $client = new SoapClient($wsdl, ['exceptions' => true]);
    $city = isset($_GET['city']) ? $_GET['city'] : 'Mumbai';
    $country = isset($_GET['country']) ? $_GET['country'] : 'India';
    $res = $client->GetWeather(['CityName' => $city, 'CountryName' => $country]);
    // The response is often an XML string; just print it
    echo is_object($res) ? print_r($res, true) : $res;
} catch (Exception $e) {
    echo "GlobalWeather call failed: " . $e->getMessage() . "\n";
    echo "Tip: run 'tempconvert_client.php' for a reliable SOAP WSDL demo.";
}
