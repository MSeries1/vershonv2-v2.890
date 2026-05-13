<?php
// Inicia la sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carga las dependencias necesarias (no header.php)
require_once __DIR__ . '/../conexiones/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Verificar que el usuario esté logueado
if (!isLoggedIn()) {
    header('Location: ' . BASE_URL . 'php/login.php');
    exit;
}

// Solo procesar si es una petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    $userId = $_SESSION['user_id'];

    // Verificar que no sea ya vendedor
    $stmt = $conn->prepare("SELECT id FROM sellers WHERE user_id = ?");
    $stmt->execute([$userId]);
    if ($stmt->fetch()) {
        // Ya es vendedor, redirigir a perfil o mis_productos
        header('Location: ' . BASE_URL . 'php/perfil.php?seller=already');
        exit;
    }

    // Insertar en sellers con un nombre de tienda por defecto
    $storeName = "Tienda de " . $_SESSION['user_name'];
    $stmt = $conn->prepare("INSERT INTO sellers (user_id, store_name) VALUES (?, ?)");
    $stmt->execute([$userId, $storeName]);

    // Redirigir a la página de agregar producto o inicio
    header('Location: ' . BASE_URL . 'php/add_product.php?activated=1');
    exit;
}

// Si alguien accede directamente sin POST, redirigir al index
header('Location: ' . BASE_URL . 'index.php');
exit;