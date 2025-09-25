<?php
class FactorialService {
    public function getFactorial($num) {
        $num = intval($num);
        if ($num < 0) return "Invalid input";
        $fact = 1;
        for ($i=1; $i<= $num; $i++) $fact *= $i;
        return $fact;
    }
}
$options = ['uri' => 'http://localhost/soap04'];
$server = new SoapServer(null, $options);
$server->setClass('FactorialService');
$server->handle();
