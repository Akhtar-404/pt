<?php
function getTemperature($city) {
    $data = [
        "Delhi" => "42°C",
        "Mumbai" => "34°C",
        "Chennai" => "36°C",
        "Kolkata" => "33°C",
        "Bangalore" => "29°C"
    ];
    return isset($data[$city]) ? "Temperature in $city is {$data[$city]}" : "City not found";
}
$options = ['uri' => "http://localhost/soap02"];
$server = new SoapServer(null, $options);
$server->addFunction("getTemperature");
$server->handle();
