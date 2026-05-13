<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../conexiones/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$product_id = $_POST['product_id'] ?? 0;
$rating = (int) ($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if (!$product_id || $rating < 1 || $rating > 5 || empty($comment)) {
    header('Location: view.php?id=' . $product_id . '&error=Datos+incorrectos');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Verificar que el usuario no haya reseñado antes el mismo producto
$stmt = $conn->prepare("SELECT id FROM reviews WHERE product_id = ? AND user_id = ?");
$stmt->execute([$product_id, $userId]);
if ($stmt->fetch()) {
    header('Location: view.php?id=' . $product_id . '&error=Ya+dejaste+una+reseña+para+este+producto');
    exit;
}

$stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
$stmt->execute([$product_id, $userId, $rating, $comment]);

header('Location: ' . BASE_URL . 'php/view.php?id=' . $product_id . '&success=Reseña+publicada');
exit;