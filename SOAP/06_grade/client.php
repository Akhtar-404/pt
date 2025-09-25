<?php
$options = [
    'location' => 'http://localhost/ws_all_practicals/SOAP/06_grade/server.php',
    'uri'      => 'http://localhost/soap06'
];
$client = new SoapClient(null, $options);
$marks = isset($_GET['m']) ? $_GET['m'] : 72;
echo "Marks: $marks → Grade: " . htmlspecialchars($client->getGrade($marks));
