<?php
class RectangleService {
    public function getArea($length, $width) {
        $l = floatval($length); $w = floatval($width);
        if ($l < 0 || $w < 0) return "Invalid input";
        return $l * $w;
    }
}
$options = ['uri' => 'http://localhost/soap05'];
$server = new SoapServer(null, $options);
$server->setClass('RectangleService');
$server->handle();
