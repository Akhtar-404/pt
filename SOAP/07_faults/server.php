<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Content-Type: text/plain");
    echo "This is a SOAP endpoint. Use a SOAP client.";
    exit;
}
class MySoapService {
    public function processRequest($type) {
        $faultActor = "https://example.com/soap";
        switch ($type) {
            case "VersionMismatch":
                throw new SoapFault("VersionMismatch", "Invalid SOAP version used.", $faultActor, "<details>Expected SOAP 1.1</details>");
            case "MustUnderstand":
                throw new SoapFault("MustUnderstand", "Header element not understood.", $faultActor, "<details>Missing required header</details>");
            case "Client":
                throw new SoapFault("Client", "Bad request - check input", $faultActor, "<details>Invalid XML</details>");
            case "Server":
                throw new SoapFault("Server", "Internal server error occurred.", $faultActor, "<details>DB connection failed</details>");
            default:
                return "Request processed successfully for type: $type";
        }
    }
}
$server = new SoapServer(null, ['uri' => "http://localhost/soap07"]);
$server->setClass("MySoapService");
$server->handle();
