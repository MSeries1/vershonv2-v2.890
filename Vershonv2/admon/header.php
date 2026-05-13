<?php require_once __DIR__ . '/includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo | Nostalgia Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        .sidebar {
            background: linear-gradient(180deg, #2a0845, #4a1c6e);
            min-height: 100vh;
            transition: all 0.3s;
        }

        .sidebar .nav-link {
            color: #e0d4f0;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 4px 10px;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #c92a7e;
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 24px;
            text-align: center;
        }

        .navbar-admin {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
            margin: 15px 20px 0 20px;
            padding: 10px 20px;
        }

        .card-stats {
            border: none;
            border-radius: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .footer-admin {
            background: white;
            border-radius: 20px;
            margin: 20px;
            padding: 20px;
            text-align: center;
            color: #6c757d;
        }

        .btn-icon {
            border-radius: 50px;
            padding: 8px 20px;
        }

        .table-custom th {
            background: #f8f9fa;
        }

        .animate-fade {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-auto sidebar p-3" style="width: 280px;">
                <div class="text-center py-4">
                    <i class="bi bi-shop fs-1 text-white"></i>
                    <h4 class="text-white mt-2">Nostalgia Shop</h4>
                    <small class="text-white-50">Administración</small>
                </div>
                <hr class="bg-secondary">
                <nav class="nav flex-column">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"
                        href="index.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : ''; ?>"
                        href="usuarios.php">
                        <i class="bi bi-people"></i> Usuarios
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'vendedores.php' ? 'active' : ''; ?>"
                        href="vendedores.php">
                        <i class="bi bi-shop"></i> Vendedores
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categorias.php' ? 'active' : ''; ?>"
                        href="categorias.php">
                        <i class="bi bi-tags"></i> Categorías
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'productos.php' ? 'active' : ''; ?>"
                        href="productos.php">
                        <i class="bi bi-box-seam"></i> Productos
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pedidos.php' ? 'active' : ''; ?>"
                        href="pedidos.php">
                        <i class="bi bi-cart-check"></i> Pedidos
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tickets.php' ? 'active' : ''; ?>"
                        href="tickets.php">
                        <i class="bi bi-headset"></i> Tickets
                        <?php
                        $ticketCount = $conn->query("SELECT COUNT(*) FROM support_tickets WHERE status='open'")->fetchColumn();
                        if ($ticketCount > 0): ?>
                            <span class="badge bg-danger ms-2">
                                <?php echo $ticketCount; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reviews.php' ? 'active' : ''; ?>"
                        href="reviews.php">
                        <i class="bi bi-star"></i> Reseñas
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cupones.php' ? 'active' : ''; ?>"
                        href="cupones.php">
                        <i class="bi bi-ticket-perforated"></i> Cupones
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'perfil.php' ? 'active' : ''; ?>"
                        href="perfil.php">
                        <i class="bi bi-person-circle"></i> Mi Perfil
                    </a>
                    <hr class="bg-secondary">
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                    </a>
                </nav>
            </div>

            <!-- Main content -->
            <div class="col" style="overflow-x: hidden;">
                <div class="navbar-admin d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Bienvenido,
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </h5>
                        <small class="text-muted">Panel de control</small>
                    </div>
                    <div>
                        <span class="badge bg-danger rounded-pill">Admin</span>
                        <a href="../index.php" class="btn btn-sm btn-outline-secondary ms-2" target="_blank">
                            <i class="bi bi-eye"></i> Ver tienda
                        </a>
                    </div>
                </div>
                <div class="p-3 animate-fade">

                </div>