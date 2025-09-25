<?php
class FinanceService {
    public function simpleInterest($p, $r, $t) {
        $p = floatval($p); $r = floatval($r); $t = floatval($t);
        if ($p<0 || $r<0 || $t<0) return "Invalid input";
        return ($p * $r * $t) / 100.0;
    }
}
$options = ['uri'=>'http://localhost/esoap01'];
$server = new SoapServer(null, $options);
$server->setClass('FinanceService');
$server->handle();
