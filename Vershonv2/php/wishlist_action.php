<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../conexiones/config.php';

if (!isLoggedIn()) {
    header('Location: ' . BASE_URL . 'php/login.php');
    exit;
}

$product_id = $_POST['product_id'] ?? 0;
if (!$product_id) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
$stmt->execute([$userId, $product_id]);
$exists = $stmt->fetch();

if ($exists) {
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $product_id]);
} else {
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $stmt->execute([$userId, $product_id]);
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;