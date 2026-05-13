<?php
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function getCartCount($conn)
{
    if (!isLoggedIn())
        return 0;
    $stmt = $conn->prepare("SELECT SUM(ci.quantity) as total FROM cart_items ci JOIN cart c ON ci.cart_id = c.id WHERE c.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return (int) ($stmt->fetch()['total'] ?? 0);
}

function getWishlistCount($conn)
{
    if (!isLoggedIn())
        return 0;
    $stmt = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return (int) $stmt->fetchColumn();
}

function getNotificationCount($conn)
{
    if (!isLoggedIn())
        return 0;
    $stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND read_status = 0");
    $stmt->execute([$_SESSION['user_id']]);
    return (int) $stmt->fetchColumn();
}

function showAlert($msg, $type = 'danger')
{
    return "<div class='alert alert-$type alert-dismissible fade show' role='alert'>$msg<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}
function addNotification($conn, $userId, $title, $message)
{
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $title, $message]);
}
function getImageUrl($path)
{
    if (empty($path)) {
        return 'https://placehold.co/600x600/e9c9b0/5a3e2b?text=Sin+Imagen';
    }
    // Si ya es una URL absoluta (http o https)
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    // Si es una ruta local (uploads/...), anteponer BASE_URL
    return BASE_URL . ltrim($path, '/');
}
function isAdmin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

?>