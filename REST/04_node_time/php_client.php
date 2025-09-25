<?php
$apiUrl = "http://localhost:3000/time";
$response = @file_get_contents($apiUrl);
if ($response !== false) {
    $data = json_decode($response, true);
    echo "<h3>Current Time from Node.js API</h3>";
    echo "Time: " . htmlspecialchars($data['time'] ?? '');
} else {
    echo "Failed to connect to the Node.js API.";
}
