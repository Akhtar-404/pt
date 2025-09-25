<?php
class CurrencyConverter {
    private $apiUrl = "https://open.er-api.com/v6/latest/USD";
    private $rates = [];
    public function __construct() {
        $json = @file_get_contents($this->apiUrl);
        if ($json !== false) {
            $data = json_decode($json, true);
            if ($data && isset($data['rates'])) {
                $this->rates = $data['rates'];
            }
        }
    }
    public function convertCurrency($from, $to, $amount) {
        $from = strtoupper($from);
        $to   = strtoupper($to);
        $amount = floatval($amount);
        if (empty($this->rates)) return "Error fetching exchange rates";
        if (!isset($this->rates[$from]) || !isset($this->rates[$to])) return "Currency code not supported";
        $usdAmount = $amount / $this->rates[$from];
        $converted = $usdAmount * $this->rates[$to];
        return round($converted, 2);
    }
}
$options = ['uri' => 'http://localhost/soap03b'];
$server = new SoapServer(null, $options);
$server->setClass("CurrencyConverter");
$server->handle();
