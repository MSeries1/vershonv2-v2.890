<?php require_once 'header.php'; ?>

<?php
if (isset($_GET['disable'])) {
    $uid = (int) $_GET['disable'];
    $conn->prepare("UPDATE users SET role = 'customer' WHERE id = ?")->execute([$uid]);
    $conn->prepare("DELETE FROM sellers WHERE user_id = ?")->execute([$uid]);
    header('Location: vendedores.php');
    exit;
}

$vendedores = $conn->query("
    SELECT u.id, u.name, u.email, s.store_name, s.created_at as seller_since
    FROM sellers s
    JOIN users u ON s.user_id = u.id
    ORDER BY s.created_at DESC
")->fetchAll();
?>

<div class="pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-shop"></i> Vendedores registrados</h2>
</div>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Tienda</th>
            <th>Desde</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($vendedores as $v): ?>
            <tr>
                <td>
                    <?php echo $v['id']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($v['name']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($v['email']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($v['store_name']); ?>
                </td>
                <td>
                    <?php echo date('d/m/Y', strtotime($v['seller_since'])); ?>
                </td>
                <td>
                    <a href="?disable=<?php echo $v['id']; ?>" class="btn btn-sm btn-warning"
                        onclick="return confirm('Deshabilitar vendedor? Se convertirá en cliente normal.')">Deshabilitar</a>
                    <a href="productos.php?vendedor=<?php echo $v['id']; ?>" class="btn btn-sm btn-info">Ver productos</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'footer.php'; ?>