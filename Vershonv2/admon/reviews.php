<?php require_once 'header.php'; ?>

<?php
if (isset($_GET['delete'])) {
    $rid = (int) $_GET['delete'];
    $conn->prepare("DELETE FROM reviews WHERE id = ?")->execute([$rid]);
    header('Location: reviews.php');
    exit;
}

$reviews = $conn->query("
    SELECT r.*, u.name as user_name, p.name as product_name
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    ORDER BY r.created_at DESC
")->fetchAll();
?>

<div class="d-flex justify-content-between pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-star"></i> Reseñas de productos</h2>
</div>

<table class="table table-hover">
    <thead class="table-dark">
        <tr>
            <th>Usuario</th>
            <th>Producto</th>
            <th>Rating</th>
            <th>Comentario</th>
            <th>Fecha</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reviews as $rev): ?>
            <tr>
                <td>
                    <?php echo htmlspecialchars($rev['user_name']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($rev['product_name']); ?>
                </td>
                <td>
                    <?php echo str_repeat('⭐', $rev['rating']); ?>
                </td>
                <td>
                    <?php echo nl2br(htmlspecialchars($rev['comment'])); ?>
                </td>
                <td>
                    <?php echo date('d/m/Y', strtotime($rev['created_at'])); ?>
                </td>
                <td><a href="?delete=<?php echo $rev['id']; ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Eliminar reseña?')">Eliminar</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'footer.php'; ?>