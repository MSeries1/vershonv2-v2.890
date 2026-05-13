<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Obtener datos actuales
$stmt = $conn->prepare("SELECT name, email, phone, role FROM users WHERE id = ?");
$stmt->execute([$userId]);
$userData = $stmt->fetch();

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- Cambiar información básica ---
    if (isset($_POST['update_info'])) {
        $newName = trim($_POST['name'] ?? '');
        $newPhone = trim($_POST['phone'] ?? '');

        if (!empty($newName)) {
            $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$newName, $newPhone, $userId]);
            $_SESSION['user_name'] = $newName;
            $msg = '<div class="alert alert-success">Perfil actualizado correctamente.</div>';
            // refrescar datos
            $stmt = $conn->prepare("SELECT name, email, phone, role FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $userData = $stmt->fetch();
        } else {
            $error = 'El nombre es obligatorio.';
        }
    }

    // --- Cambiar contraseña ---
    if (isset($_POST['change_password'])) {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        // Verificar contraseña actual
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $hashed = $stmt->fetchColumn();

        if (empty($currentPass) || !password_verify($currentPass, $hashed)) {
            $error = 'La contraseña actual es incorrecta.';
        } elseif (strlen($newPass) < 6) {
            $error = 'La nueva contraseña debe tener al menos 6 caracteres.';
        } elseif ($newPass !== $confirmPass) {
            $error = 'Las contraseñas nuevas no coinciden.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$newHash, $userId]);
            $msg = '<div class="alert alert-success">Contraseña actualizada correctamente.</div>';
        }
    }
}
?>

<div class="container py-5">
    <div class="row">
        <!-- Tarjeta lateral -->
        <div class="col-lg-4">
            <div class="card shadow-sm text-center mb-4">
                <div class="card-body">
                    <i class="bi bi-person-circle display-1 text-muted"></i>
                    <h4 class="mt-3"><?php echo htmlspecialchars($userData['name']); ?></h4>
                    <p class="text-muted"><?php echo $userData['role']; ?></p>
                    <span class="badge bg-secondary"><?php echo htmlspecialchars($userData['email']); ?></span>
                </div>
            </div>
        </div>

        <!-- Formularios -->
        <div class="col-lg-8">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php echo $msg; ?>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Información personal</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Nombre</label>
                            <input type="text" name="name" class="form-control"
                                value="<?php echo htmlspecialchars($userData['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Email (no editable)</label>
                            <input type="email" class="form-control"
                                value="<?php echo htmlspecialchars($userData['email']); ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label>Teléfono</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?php echo htmlspecialchars($userData['phone']); ?>">
                        </div>
                        <button type="submit" name="update_info" class="btn btn-danger">Guardar cambios</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-lock"></i> Cambiar contraseña</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Contraseña actual</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Nueva contraseña</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                        </div>
                        <div class="mb-3">
                            <label>Confirmar nueva contraseña</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-outline-dark">Actualizar
                            contraseña</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>