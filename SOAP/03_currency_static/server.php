<?php
class CurrencyConverter {
    private $rates = [
        "USD" => 1.0,
        "INR" => 83.3,
        "EUR" => 0.92
    ];
    public function convertCurrency($from, $to, $amount) {
        $from = strtoupper($from);
        $to   = strtoupper($to);
        $amount = floatval($amount);
        if (!isset($this->rates[$from]) || !isset($this->rates[$to])) {
            return "Currency code not supported";
        }
        $usdAmount = $amount / $this->rates[$from];
        $converted = $usdAmount * $this->rates[$to];
        return round($converted, 2);
    }
}
$options = ['uri' => 'http://localhost/soap03'];
$server = new SoapServer(null, $options);
$server->setClass("CurrencyConverter");
$server->handle();
