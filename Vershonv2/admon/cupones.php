<?php require_once 'header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_coupon'])) {
    $code = strtoupper(trim($_POST['code']));
    $discount = (float) $_POST['discount'];
    $expires = $_POST['expires'];
    $conn->prepare("INSERT INTO coupons (code, discount_percent, expires_at) VALUES (?, ?, ?)")->execute([$code, $discount, $expires]);
    header('Location: cupones.php');
    exit;
}
if (isset($_GET['delete'])) {
    $cid = (int) $_GET['delete'];
    $conn->prepare("DELETE FROM coupons WHERE id = ?")->execute([$cid]);
    header('Location: cupones.php');
    exit;
}

$cupones = $conn->query("SELECT * FROM coupons ORDER BY expires_at ASC")->fetchAll();
?>

<div class="d-flex justify-content-between pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-ticket-perforated"></i> Cupones de descuento</h2>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addCouponModal"><i class="bi bi-plus-lg"></i>
        Nuevo cupón</button>
</div>

<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Código</th>
            <th>Descuento %</th>
            <th>Vence</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($cupones as $c): ?>
            <tr>
                <td><span class="badge bg-warning text-dark">
                        <?php echo htmlspecialchars($c['code']); ?>
                    </span></td>
                <td>
                    <?php echo $c['discount_percent']; ?>%
                </td>
                <td>
                    <?php echo date('d/m/Y', strtotime($c['expires_at'])); ?>
                </td>
                <td><a href="?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Eliminar cupón?')">Eliminar</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal fade" id="addCouponModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5>Nuevo cupón</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="code" class="form-control mb-2" placeholder="Código (ej: DESCUENTO20)"
                    required>
                <input type="number" step="0.01" name="discount" class="form-control mb-2" placeholder="Descuento %"
                    required>
                <input type="date" name="expires" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_coupon" class="btn btn-danger">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>