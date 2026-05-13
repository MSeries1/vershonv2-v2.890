<?php require_once 'header.php'; ?>

<?php
if (isset($_GET['update_status'])) {
    $oid = (int) $_GET['update_status'];
    $status = $_GET['status'];
    $conn->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $oid]);
    header('Location: pedidos.php');
    exit;
}

$pedidos = $conn->query("
    SELECT o.*, u.name as user_name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
")->fetchAll();
?>

<div class="pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-cart-check"></i> Pedidos</h2>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pedidos as $ped): ?>
            <tr>
                <td>
                    <?php echo $ped['id']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($ped['user_name']); ?>
                </td>
                <td>$
                    <?php echo number_format($ped['total_price'], 2); ?>
                </td>
                <td>
                    <select onchange="window.location.href='?update_status=<?php echo $ped['id']; ?>&status='+this.value"
                        class="form-select form-select-sm w-auto">
                        <option value="pending" <?php echo $ped['status'] == 'pending' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="paid" <?php echo $ped['status'] == 'paid' ? 'selected' : ''; ?>>Pagado</option>
                        <option value="shipped" <?php echo $ped['status'] == 'shipped' ? 'selected' : ''; ?>>Enviado</option>
                        <option value="delivered" <?php echo $ped['status'] == 'delivered' ? 'selected' : ''; ?>>Entregado
                        </option>
                        <option value="cancelled" <?php echo $ped['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelado
                        </option>
                    </select>
                </td>
                <td>
                    <?php echo date('d/m/Y', strtotime($ped['created_at'])); ?>
                </td>
                <td>
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                        data-bs-target="#detalleModal<?php echo $ped['id']; ?>">Ver detalles</button>
                </td>
            </tr>
            <!-- Modal detalle pedido -->
            <div class="modal fade" id="detalleModal<?php echo $ped['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5>Pedido #
                                <?php echo $ped['id']; ?>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <?php
                            $items = $conn->prepare("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                            $items->execute([$ped['id']]);
                            ?>
                            <ul class="list-group">
                                <?php while ($item = $items->fetch()): ?>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <?php echo htmlspecialchars($item['name']); ?> x
                                        <?php echo $item['quantity']; ?>
                                        <span>$
                                            <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                        </span>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                            <hr>
                            <strong>Total: $
                                <?php echo number_format($ped['total_price'], 2); ?>
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'footer.php'; ?>