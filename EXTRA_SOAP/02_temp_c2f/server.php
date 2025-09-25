<?php
class TempService {
    public function celsiusToFahrenheit($c) { return (float)$c * 9/5 + 32; }
}
$options = ['uri'=>'http://localhost/esoap02'];
$server = new SoapServer(null, $options);
$server->setClass('TempService');
$server->handle();
