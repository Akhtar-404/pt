<?php
class CalculatorService {
    public function add($a,$b){ return floatval($a)+floatval($b); }
    public function sub($a,$b){ return floatval($a)-floatval($b); }
    public function mul($a,$b){ return floatval($a)*floatval($b); }
    public function div($a,$b){ $b=floatval($b); if($b==0) return "Division by zero"; return floatval($a)/$b; }
}
$options = ['uri'=>'http://localhost/esoap03'];
$server = new SoapServer(null, $options);
$server->setClass('CalculatorService');
$server->handle();
