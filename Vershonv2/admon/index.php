<?php require_once 'header.php'; ?>

<?php
// Estadísticas
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $conn->query("SELECT SUM(total_price) FROM orders WHERE status IN ('paid','delivered')")->fetchColumn() ?: 0;
$totalSellers = $conn->query("SELECT COUNT(*) FROM sellers")->fetchColumn();
$pendingTickets = $conn->query("SELECT COUNT(*) FROM support_tickets WHERE status='open'")->fetchColumn();

// Ventas últimas 6 semanas
$salesData = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_price) as total
    FROM orders WHERE status IN ('paid','delivered')
    GROUP BY month ORDER BY month DESC LIMIT 6
")->fetchAll();
$months = [];
$sales = [];
foreach (array_reverse($salesData) as $row) {
    $months[] = $row['month'];
    $sales[] = $row['total'];
}
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-stats shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Usuarios</h6>
                    <h2 class="mb-0">
                        <?php echo $totalUsers; ?>
                    </h2>
                </div>
                <i class="bi bi-people fs-1 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Productos</h6>
                    <h2 class="mb-0">
                        <?php echo $totalProducts; ?>
                    </h2>
                </div>
                <i class="bi bi-box-seam fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Pedidos</h6>
                    <h2 class="mb-0">
                        <?php echo $totalOrders; ?>
                    </h2>
                </div>
                <i class="bi bi-cart-check fs-1 text-warning opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stats shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Ingresos</h6>
                    <h2 class="mb-0">$
                        <?php echo number_format($totalRevenue, 2); ?>
                    </h2>
                </div>
                <i class="bi bi-currency-dollar fs-1 text-danger opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-3">
                <strong><i class="bi bi-graph-up"></i> Ventas mensuales</strong>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-3">
                <strong><i class="bi bi-exclamation-triangle"></i> Resumen rápido</strong>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        Vendedores activos <span class="badge bg-primary rounded-pill">
                            <?php echo $totalSellers; ?>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        Tickets abiertos <span class="badge bg-warning rounded-pill">
                            <?php echo $pendingTickets; ?>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        Pedidos pendientes <span class="badge bg-danger rounded-pill">
                            <?php echo $conn->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn(); ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="card shadow-sm border-0 rounded-4 mt-4">
            <div class="card-header bg-white border-0 pt-3">
                <strong><i class="bi bi-calendar"></i> Acciones rápidas</strong>
            </div>
            <div class="card-body">
                <a href="usuarios.php" class="btn btn-outline-danger btn-sm w-100 mb-2"><i class="bi bi-person-add"></i>
                    Nuevo usuario</a>
                <a href="categorias.php" class="btn btn-outline-danger btn-sm w-100 mb-2"><i class="bi bi-tag"></i>
                    Gestionar categorías</a>
                <a href="cupones.php" class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-ticket"></i> Crear
                    cupón</a>
            </div>
        </div>
    </div>
</div>

<script>
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
        datasets: [{
            label: 'Ventas (MXN)',
            data: <?php echo json_encode($sales); ?>,
            borderColor: '#c92a7e',
            backgroundColor: 'rgba(201,42,126,0.1)',
            fill: true,
            tension: 0.3,
            pointBackgroundColor: '#c92a7e',
            pointBorderColor: '#fff',
            pointRadius: 5
            }]
        },
        options: {
        responsive: true,
        plugins: { legend: { position: 'top' } }
    }
    });
</script>

<?php require_once 'footer.php'; ?>