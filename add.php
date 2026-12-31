<?php
require 'connect.php';
$hotel_name = $price = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotel_name  = trim($_POST['hotel_name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $city_id = trim($_POST['city_id'] ?? '');
    if ($hotel_name === '' || !is_numeric($price)) {
        $error = 'Enter a title and a page of more than 0.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?, ?, ?);');
        $stmt->execute([$hotel_name, $price, $city_id]);
        header('Location: index.php');
        exit;
    }
}