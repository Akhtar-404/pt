<?php
function getTemperature($city) {
    $cityTemperatures = [
        "Delhi" => "42°C",
        "Mumbai" => "34°C",
        "Chennai" => "36°C",
        "Kolkata" => "33°C",
        "Bangalore" => "29°C",
    ];
    if (array_key_exists($city, $cityTemperatures)) {
        return "Temperature in $city is " . $cityTemperatures[$city];
    }
    return "City not found";
}
$options = ['uri' => 'http://localhost/soap01'];
$server = new SoapServer(null, $options);
$server->addFunction("getTemperature");
$server->handle();