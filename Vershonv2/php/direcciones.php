<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

$msg = '';
// Guardar nueva dirección
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_address'])) {
    $street = trim($_POST['street']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $country = trim($_POST['country']);
    $postal = trim($_POST['postal_code']);

    $stmt = $conn->prepare("INSERT INTO addresses (user_id, street, city, state, country, postal_code) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$userId, $street, $city, $state, $country, $postal]);
    $msg = '<div class="alert alert-success">Dirección agregada.</div>';
}

// Eliminar dirección
if (isset($_GET['delete'])) {
    $addrId = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM addresses WHERE id = ? AND user_id = ?");
    $stmt->execute([$addrId, $userId]);
    header('Location: direcciones.php');
    exit;
}

$addresses = $conn->prepare("SELECT * FROM addresses WHERE user_id = ?");
$addresses->execute([$userId]);
$addressList = $addresses->fetchAll();
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-geo-alt-fill me-2"></i>Mis Direcciones</h2>
    <?php echo $msg; ?>
    <div class="row">
        <?php foreach ($addressList as $addr): ?>
            <div class="col-md-6 mb-3">
                <div class="card border-left-primary shadow-sm">
                    <div class="card-body">
                        <p class="mb-1"><strong><?php echo htmlspecialchars($addr['street']); ?></strong></p>
                        <p class="mb-1 text-muted">
                            <?php echo htmlspecialchars($addr['city'] . ', ' . $addr['state'] . ', ' . $addr['country']); ?>
                        </p>
                        <p class="mb-1 small">CP: <?php echo htmlspecialchars($addr['postal_code']); ?></p>
                        <a href="?delete=<?php echo $addr['id']; ?>" class="btn btn-sm btn-outline-danger mt-2">Eliminar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">Agregar nueva
        dirección</button>

    <!-- Modal para agregar dirección -->
    <div class="modal fade" id="addAddressModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5>Nueva Dirección</h5>
                </div>
                <div class="modal-body">
                    <input name="street" class="form-control mb-2" placeholder="Calle y número" required>
                    <input name="city" class="form-control mb-2" placeholder="Ciudad">
                    <input name="state" class="form-control mb-2" placeholder="Estado">
                    <input name="country" class="form-control mb-2" placeholder="País">
                    <input name="postal_code" class="form-control mb-2" placeholder="Código Postal">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add_address" class="btn btn-danger">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>