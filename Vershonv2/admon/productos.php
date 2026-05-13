<?php require_once 'header.php'; ?>

<?php
if (isset($_GET['toggle'])) {
    $pid = (int) $_GET['toggle'];
    $conn->prepare("UPDATE products SET status = IF(status='active','inactive','active') WHERE id = ?")->execute([$pid]);
    header('Location: productos.php');
    exit;
}
if (isset($_GET['delete'])) {
    $pid = (int) $_GET['delete'];
    $conn->prepare("DELETE FROM products WHERE id = ?")->execute([$pid]);
    header('Location: productos.php');
    exit;
}

$productos = $conn->query("
    SELECT p.*, u.name as seller_name, (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) as image
    FROM products p
    JOIN sellers s ON p.seller_id = s.id
    JOIN users u ON s.user_id = u.id
    ORDER BY p.id DESC
")->fetchAll();
?>

<div class="pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-box-seam"></i> Productos</h2>
</div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Vendedor</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td>
                        <?php echo $p['id']; ?>
                    </td>
                    <td><img src="<?php echo getImageUrl($p['image']); ?>" width="50" height="50" class="rounded"
                            style="object-fit:cover;"></td>
                    <td>
                        <?php echo htmlspecialchars($p['name']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($p['seller_name']); ?>
                    </td>
                    <td>$
                        <?php echo number_format($p['price'], 2); ?>
                    </td>
                    <td><span class="badge bg-<?php echo $p['status'] == 'active' ? 'success' : 'secondary'; ?>">
                            <?php echo $p['status']; ?>
                        </span></td>
                    <td>
                        <a href="?toggle=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning">Cambiar estado</a>
                        <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'footer.php'; ?>