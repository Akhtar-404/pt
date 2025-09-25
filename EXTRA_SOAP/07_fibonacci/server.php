<?php
class FibonacciService {
    public function generate($n) {
        $n = intval($n);
        if ($n <= 0) return [];
        $a=0; $b=1; $res=[$a];
        if ($n>1) $res[]=$b;
        for ($i=3; $i<=$n; $i++) {
            $c=$a+$b; $res[]=$c; $a=$b; $b=$c;
        }
        return $res;
    }
}
$options = ['uri'=>'http://localhost/esoap07'];
$server = new SoapServer(null, $options);
$server->setClass('FibonacciService');
$server->handle();
