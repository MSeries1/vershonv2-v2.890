<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Obtener órdenes del usuario y sus pagos asociados
$stmt = $conn->prepare("
    SELECT p.id, p.order_id, p.payment_method, p.amount, p.status, p.paid_at,
           o.total_price, o.status AS order_status
    FROM payments p
    JOIN orders o ON p.order_id = o.id
    WHERE o.user_id = ?
    ORDER BY p.paid_at DESC
");
$stmt->execute([$userId]);
$payments = $stmt->fetchAll();
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-credit-card me-2"></i>Historial de Pagos</h2>

    <?php if (empty($payments)): ?>
        <div class="alert alert-info">Aún no tienes pagos registrados.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID Pago</th>
                        <th>Pedido #</th>
                        <th>Método</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td>
                                <?php echo $p['id']; ?>
                            </td>
                            <td>#
                                <?php echo $p['order_id']; ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($p['payment_method']); ?>
                            </td>
                            <td class="fw-bold text-success">$
                                <?php echo number_format($p['amount'], 2); ?>
                            </td>
                            <td>
                                <span
                                    class="badge bg-<?php echo $p['status'] == 'completed' ? 'success' : ($p['status'] == 'failed' ? 'danger' : 'warning'); ?>">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $p['paid_at'] ? date('d/m/Y H:i', strtotime($p['paid_at'])) : '—'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>