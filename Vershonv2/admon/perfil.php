<?php require_once 'header.php'; ?>

<?php
$msg = '';
$error = '';
$userId = $_SESSION['user_id'];

// Actualizar perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
    $stmt->execute([$name, $phone, $userId]);
    $_SESSION['user_name'] = $name;
    $msg = '<div class="alert alert-success">Perfil actualizado.</div>';
}

// Cambiar contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $hashed = $stmt->fetchColumn();

    if (!password_verify($current, $hashed)) {
        $error = '<div class="alert alert-danger">Contraseña actual incorrecta.</div>';
    } elseif (strlen($new) < 6) {
        $error = '<div class="alert alert-danger">La nueva contraseña debe tener al menos 6 caracteres.</div>';
    } elseif ($new !== $confirm) {
        $error = '<div class="alert alert-danger">Las contraseñas nuevas no coinciden.</div>';
    } else {
        $newHash = password_hash($new, PASSWORD_DEFAULT);
        $conn->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$newHash, $userId]);
        $msg = '<div class="alert alert-success">Contraseña actualizada.</div>';
    }
}

$userData = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ?");
$userData->execute([$userId]);
$user = $userData->fetch();
?>

<div class="pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-person-circle"></i> Mi Perfil</h2>
</div>

<?php echo $msg . $error; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white fw-bold">Información personal</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" name="name" class="form-control"
                            value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Email (no editable)</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>"
                            disabled>
                    </div>
                    <div class="mb-3">
                        <label>Teléfono</label>
                        <input type="text" name="phone" class="form-control"
                            value="<?php echo htmlspecialchars($user['phone']); ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-danger">Actualizar perfil</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white fw-bold">Cambiar contraseña</div>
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
                    <button type="submit" name="change_password" class="btn btn-outline-danger">Actualizar
                        contraseña</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>