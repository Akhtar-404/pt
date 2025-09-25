<?php
header('Content-Type: application/json');
$products = [
  ['id'=>1,'name'=>'Phone','price'=>19999,'rating'=>4.5],
  ['id'=>2,'name'=>'Laptop','price'=>58999,'rating'=>4.7],
  ['id'=>3,'name'=>'Headphones','price'=>2999,'rating'=>4.2],
  ['id'=>4,'name'=>'Keyboard','price'=>1499,'rating'=>4.0],
  ['id'=>5,'name'=>'Smartwatch','price'=>9999,'rating'=>4.6],
];
usort($products, function($a,$b){ return $b['rating'] <=> $a['rating']; });
$limit = isset($_GET['limit']) ? max(1, intval($_GET['limit'])) : 3;
echo json_encode(array_slice($products, 0, $limit));
