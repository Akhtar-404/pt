<?php
class TimeService {
    public function now() { return date('Y-m-d H:i:s'); }
}
$options = ['uri'=>'http://localhost/esoap04'];
$server = new SoapServer(null, $options);
$server->setClass('TimeService');
$server->handle();
