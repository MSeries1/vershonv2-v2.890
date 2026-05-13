<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Obtener pedidos del usuario
$orders = $conn->prepare("SELECT o.id, o.total_price, o.status, o.created_at, 
                                 (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) as items
                          FROM orders o 
                          WHERE o.user_id = ? 
                          ORDER BY o.created_at DESC");
$orders->execute([$userId]);
$ordersList = $orders->fetchAll();
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-bag-check-fill me-2"></i>Mis Compras</h2>
    <?php if (empty($ordersList)): ?>
        <div class="alert alert-info">Aún no tienes pedidos.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Pedido #</th>
                        <th>Productos</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ordersList as $order): ?>
                        <tr>
                            <td>#
                                <?php echo $order['id']; ?>
                            </td>
                            <td>
                                <?php echo $order['items']; ?> artículos
                            </td>
                            <td class="fw-bold text-success">$
                                <?php echo number_format($order['total_price'], 2); ?>
                            </td>
                            <td>
                                <span
                                    class="badge bg-<?php echo $order['status'] == 'delivered' ? 'success' : ($order['status'] == 'cancelled' ? 'danger' : 'warning'); ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo date('d/m/Y', strtotime($order['created_at'])); ?>
                            </td>
                            <td><a href="#" class="btn btn-sm btn-outline-primary">Ver detalle</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>