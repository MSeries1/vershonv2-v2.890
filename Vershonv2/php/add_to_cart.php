<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../conexiones/config.php';

header('Content-Type: application/json');
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para añadir al carrito', 'redirect' => BASE_URL . 'php/login.php']);
    exit;
}

$product_id = $_POST['product_id'] ?? 0;
$quantity = (int) ($_POST['quantity'] ?? 1);
if (!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Producto no válido']);
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Obtener o crear carrito del usuario
$stmt = $conn->prepare("SELECT id FROM cart WHERE user_id = ?");
$stmt->execute([$userId]);
$cart = $stmt->fetch();
if (!$cart) {
    $stmt = $conn->prepare("INSERT INTO cart (user_id) VALUES (?)");
    $stmt->execute([$userId]);
    $cartId = $conn->lastInsertId();
} else {
    $cartId = $cart['id'];
}

// Verificar si el item ya existe en el carrito
$stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
$stmt->execute([$cartId, $product_id]);
$item = $stmt->fetch();
if ($item) {
    $newQty = $item['quantity'] + $quantity;
    $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $stmt->execute([$newQty, $item['id']]);
} else {
    $stmt = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$cartId, $product_id, $quantity]);
}

echo json_encode(['success' => true, 'message' => 'Producto añadido al carrito']);