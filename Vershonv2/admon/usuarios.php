<?php require_once 'header.php'; ?>

<?php
$msg = '';
$error = '';

// Agregar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    try {
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?,?,?,?,?)");
        $stmt->execute([$name, $email, $phone, $password, $role]);
        $msg = '<div class="alert alert-success">Usuario creado exitosamente.</div>';
    } catch (PDOException $e) {
        $error = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
    }
}

// Editar rol
if (isset($_GET['edit_role'])) {
    $uid = (int) $_GET['edit_role'];
    $newRole = $_GET['role'];
    $conn->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$newRole, $uid]);
    header('Location: usuarios.php');
    exit;
}

// Eliminar usuario (no permitir eliminarse a sí mismo)
if (isset($_GET['delete']) && $_GET['delete'] != $_SESSION['user_id']) {
    $uid = (int) $_GET['delete'];
    $conn->prepare("DELETE FROM users WHERE id = ?")->execute([$uid]);
    header('Location: usuarios.php');
    exit;
}

$usuarios = $conn->query("SELECT id, name, email, phone, role, created_at FROM users ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap align-items-center pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-people"></i> Gestión de Usuarios</h2>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addUserModal"><i
            class="bi bi-person-plus"></i> Nuevo usuario</button>
</div>

<?php echo $msg . $error; ?>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td>
                        <?php echo $u['id']; ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($u['name']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($u['email']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($u['phone']); ?>
                    </td>
                    <td>
                        <span
                            class="badge bg-<?php echo $u['role'] == 'admin' ? 'danger' : ($u['role'] == 'seller' ? 'warning' : 'secondary'); ?>">
                            <?php echo $u['role']; ?>
                        </span>
                    </td>
                    <td>
                        <?php echo date('d/m/Y', strtotime($u['created_at'])); ?>
                    </td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">Cambiar
                                rol</button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item"
                                        href="?edit_role=<?php echo $u['id']; ?>&role=customer">Cliente</a></li>
                                <li><a class="dropdown-item"
                                        href="?edit_role=<?php echo $u['id']; ?>&role=seller">Vendedor</a></li>
                                <li><a class="dropdown-item"
                                        href="?edit_role=<?php echo $u['id']; ?>&role=admin">Administrador</a></li>
                            </ul>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal agregar usuario -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5>Agregar usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-2" placeholder="Nombre completo" required>
                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                <input type="text" name="phone" class="form-control mb-2" placeholder="Teléfono">
                <input type="password" name="password" class="form-control mb-2" placeholder="Contraseña" required>
                <select name="role" class="form-select">
                    <option value="customer">Cliente</option>
                    <option value="seller">Vendedor</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_user" class="btn btn-danger">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>