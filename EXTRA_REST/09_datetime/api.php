<?php
header('Content-Type: application/json');
echo json_encode(['now'=>date('Y-m-d H:i:s')]);
