<?php
session_start();
require_once __DIR__ . '/../conexiones/config.php';

$error = '';
$step = isset($_SESSION['reg_verify_code']) ? 2 : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register_step1'])) {
        // Paso 1: Recibir datos y generar código de verificación
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $pass = $_POST['password'] ?? '';

        if (empty($name) || empty($email) || empty($phone) || empty($pass)) {
            $error = 'Todos los campos son obligatorios.';
            $step = 1;
        } else {
            // Guardar datos temporalmente en sesión
            $_SESSION['temp_user'] = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'pass' => password_hash($pass, PASSWORD_DEFAULT)
            ];
            // Generar código de 4 dígitos (simulación, en producción se enviaría por email/SMS)
            $_SESSION['reg_verify_code'] = rand(1000, 9999);
            $msg_code = "Tu código de verificación es: " . $_SESSION['reg_verify_code'];
            $step = 2;
        }
    }

    if (isset($_POST['verify_and_save'])) {
        // Paso 2: Verificar código y guardar usuario
        $input_code = $_POST['code'] ?? '';
        if (!isset($_SESSION['reg_verify_code']) || $input_code != $_SESSION['reg_verify_code']) {
            $error = 'Código de verificación incorrecto.';
            $step = 2;
        } else {
            try {
                $db = new Database();
                $conn = $db->getConnection();
                // Insertar en la tabla users
                $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $_SESSION['temp_user']['name'],
                    $_SESSION['temp_user']['email'],
                    $_SESSION['temp_user']['phone'],
                    $_SESSION['temp_user']['pass']
                ]);
                // Limpiar sesión temporal
                unset($_SESSION['reg_verify_code'], $_SESSION['temp_user']);
                header("Location: login.php?registered=1");
                exit;
            } catch (PDOException $e) {
                // Si hay duplicado de email o teléfono
                if ($e->getCode() == 23000) {
                    $error = 'El correo o teléfono ya están registrados.';
                } else {
                    $error = 'Error al guardar los datos.';
                }
                $step = 1;
            }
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
    <title>Nostalgia-shop | Registro</title>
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
            <?php if (isset($msg_code)): ?>
                <div class="alert alert-info py-2 small" style="border-radius:20px;"><?php echo $msg_code; ?></div>
            <?php endif; ?>

            <?php if ($step == 1): ?>
                <!-- Formulario de registro paso 1 -->
                <form method="POST">
                    <input type="text" name="name" class="form-control auth-input" placeholder="Nombre completo" required>
                    <input type="email" name="email" class="form-control auth-input" placeholder="Correo electrónico"
                        required>
                    <input type="text" name="phone" class="form-control auth-input" placeholder="Teléfono" required>
                    <input type="password" name="password" class="form-control auth-input" placeholder="Contraseña"
                        required>
                    <div class="alert alert-light border small mb-3" style="border-radius: 20px;">
                        <i class="bi bi-info-circle"></i> Al crear tu cuenta aceptas automáticamente nuestros
                        <a href="terminos.php" target="_blank">Términos y Condiciones</a>.
                    </div>
                    <button type="submit" name="register_step1" class="btn auth-btn w-100">Crear cuenta</button>
                </form>
            <?php else: ?>
                <!-- Formulario de verificación -->
                <form method="POST">
                    <p class="text-center text-muted small">Ingresa los 4 dígitos enviados a tu medio de contacto:</p>
                    <input type="number" name="code" class="form-control auth-input text-center fs-4" placeholder="0000"
                        required>
                    <button type="submit" name="verify_and_save" class="btn auth-btn w-100">Verificar Código</button>
                </form>
            <?php endif; ?>
            <div class="text-center mt-3">
                <a href="login.php" class="auth-link">¿Ya tienes cuenta? Inicia sesión</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>