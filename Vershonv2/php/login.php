<?php
session_start();
require_once __DIR__ . '/../conexiones/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Por favor, completa todos los campos.';
    } else {
        try {
            $db = new Database();
            $conn = $db->getConnection();
            // Buscar usuario por email
            $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Regenerar ID de sesión por seguridad
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                //addNotification($conn, $user['id'], 'Inicio de sesión', 'Has accedido a tu cuenta el ' . date('d/m/Y H:i'));
                if ($user['role'] === 'admin') {
                    header('Location: ' . BASE_URL . 'admon/index.php');
                } else {
                    header('Location: ' . BASE_URL . 'index.php');
                }
                exit;
            } else {
                $error = 'Credenciales incorrectas.';
            }
        } catch (PDOException $e) {
            $error = 'Error de conexión con la base de datos.';
        }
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
    <title>Nostalgia-shop | login</title>
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>img/nostalgia-shop(v2).ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>

<body class="auth-body">
    <div class="auth-card">
        <div class="auth-left">
            <img src="<?php echo BASE_URL; ?>img/fondo_log.jpg" alt="moda" onerror="this.style.display='none'">
        </div>
        <div class="auth-right">
            <h1 class="auth-title">Nostalgia-shop</h1>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small" style="border-radius:20px;"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control auth-input" placeholder="Correo electrónico"
                        required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control auth-input" placeholder="Contraseña"
                        required>
                </div>
                <button type="submit" class="btn auth-btn w-100">Conectarse</button>
            </form>

            <div class="text-center mt-3">
                <a href="#" class="auth-link">¿Olvidaste tu contraseña?</a><br><br>
                <a href="register.php" class="auth-link" style="color: #c92a7e; font-weight:600;">¿No tienes cuenta?
                    Regístrate aquí</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>