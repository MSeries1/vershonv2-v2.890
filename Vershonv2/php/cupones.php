<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();

$coupons = $conn->query("SELECT * FROM coupons WHERE expires_at >= CURDATE() ORDER BY expires_at ASC")->fetchAll();
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-ticket-perforated-fill me-2"></i>Cupones Disponibles</h2>
    <?php if (empty($coupons)): ?>
        <div class="alert alert-info">No hay cupones activos en este momento.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($coupons as $c): ?>
                <div class="col-md-4">
                    <div class="card bg-warning-subtle border-warning">
                        <div class="card-body text-center">
                            <h5 class="mb-1">
                                <?php echo htmlspecialchars($c['code']); ?>
                            </h5>
                            <p class="display-6 fw-bold text-danger">
                                <?php echo $c['discount_percent']; ?>% OFF
                            </p>
                            <small class="text-muted">Vence:
                                <?php echo date('d/m/Y', strtotime($c['expires_at'])); ?>
                            </small>
                            <button class="btn btn-sm btn-outline-dark mt-2"
                                onclick="navigator.clipboard.writeText('<?php echo $c['code']; ?>'); alert('Código copiado')">Copiar
                                código</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>