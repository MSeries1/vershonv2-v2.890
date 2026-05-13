<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../conexiones/config.php';

$db = new Database();
$conn = $db->getConnection();

$cartCount = getCartCount($conn);
$wishCount = getWishlistCount($conn);
$notifCount = getNotificationCount($conn);

// Inicializar variable isSeller
$isSeller = false;
if (isLoggedIn()) {
    $stmt = $conn->prepare("SELECT id FROM sellers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    if ($stmt->fetch()) {
        $isSeller = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=7">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nostalgia Shop</title>
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>img/nostalgia-shop(v2).ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>

<body>
    <!-- Top bar dark -->
    <nav class="navbar navbar-expand-lg bg-dark d-none d-lg-block">
        <div class="container text-white">
            <div class="w-100 d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-envelope-fill me-2"></i>
                    <a class="text-white text-decoration-none"
                        href="mailto:ventas@nostalgiashop.com">ventas@nostalgiashop.com</a>
                    <i class="bi bi-telephone-fill ms-4 me-2"></i>
                    <a class="text-white text-decoration-none" href="tel:636-130-1066">636-130-1066</a>
                </div>
                <div>
                    <?php if (isLoggedIn()): ?>
                        <span class="text-white me-3">Hola,
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </span>
                        <!-- Dropdown de perfil -->
                        <div class="btn-group">
                            <button type="button" class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="bi bi-person-circle"></i> Mi cuenta
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/perfil.php"><i
                                            class="bi bi-person"></i> Mi Perfil</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/mis_compras.php"><i
                                            class="bi bi-bag-check"></i> Mis Compras</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/direcciones.php"><i
                                            class="bi bi-geo-alt"></i> Direcciones</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/favoritos.php"><i
                                            class="bi bi-heart"></i> Favoritos</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/cupones.php"><i
                                            class="bi bi-ticket-perforated"></i> Cupones</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/soporte.php"><i
                                            class="bi bi-headset"></i> Soporte</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/terminos.php"><i
                                            class="bi bi-file-earmark-text"></i> Términos</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/pagos.php"><i
                                            class="bi bi-receipt"></i> Historial de Pagos</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/notificaciones.php"><i
                                            class="bi bi-bell"></i> Notificaciones</a></li>

                                <?php if ($isSeller): ?>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <h6 class="dropdown-header text-danger">Panel de Vendedor</h6>
                                    </li>
                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>php/mis_productos.php"><i
                                                class="bi bi-box-seam text-danger"></i> Mis Productos en Venta</a></li>
                                <?php else: ?>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li class="px-3 py-2">
                                        <form method="POST" action="<?php echo BASE_URL; ?>php/activate_seller.php">
                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Activar Modo
                                                Vendedor</button>
                                        </form>
                                    </li>
                                <?php endif; ?>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger fw-bold"
                                        href="<?php echo BASE_URL; ?>php/logout.php"><i class="bi bi-box-arrow-right"></i>
                                        Cerrar sesión</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>php/register.php" class="text-white me-3">Registrarse</a>
                        <a href="<?php echo BASE_URL; ?>php/login.php"
                            class="text-white border border-white rounded px-2 py-1">Ingresar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-danger" href="<?php echo BASE_URL; ?>index.php">Nostalgia Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <form class="d-flex mx-auto w-50" role="search" action="<?php echo BASE_URL; ?>php/productos.php"
                    method="GET">
                    <div class="input-group">
                        <input class="form-control" type="search" name="search" placeholder="Buscar productos..."
                            aria-label="Search">
                        <button class="btn btn-danger" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link"
                            href="<?php echo BASE_URL; ?>php/productos.php">Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>php/info.php">Información</a>
                    </li>
                    <!-- Si el usuario es vendedor, mostramos acceso directo para vender -->
                    <!--<?php if (isLoggedIn() && $isSeller): ?>
                        <li class="nav-item"><a class="nav-link text-danger fw-semibold"
                                href="<?php echo BASE_URL; ?>php/mis_productos.php"><i class="bi bi-shop"></i> Vender</a>
                        </li>-->
                    <?php endif; ?>
                    <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                        <a href="<?php echo BASE_URL; ?>php/favoritos.php" class="nav-link position-relative px-2">
                            <i class="bi bi-heart fs-5"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $wishCount; ?>
                            </span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>php/cart.php" class="nav-link position-relative px-2">
                            <i class="bi bi-bag fs-5"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $cartCount; ?>
                            </span>
                        </a>
                        <?php if (isLoggedIn() && $notifCount > 0): ?>
                            <a href="<?php echo BASE_URL; ?>php/notificaciones.php" class="nav-link position-relative px-2">
                                <i class="bi bi-bell fs-5"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $notifCount; ?>
                                </span>
                            </a>
                        <?php endif; ?>
                    </div>
                </ul>
            </div>
        </div>
    </nav>