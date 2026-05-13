<?php
session_start();
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id']))
    exit('No autorizado');

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id FROM sellers WHERE user_id = ?");
$stmt->execute([$userId]);
$seller = $stmt->fetch();
if (!$seller)
    exit('No eres vendedor');

$productId = $_GET['id'] ?? 0;
if (!$productId)
    exit('ID no proporcionado');

// Verificar propiedad
$stmt = $conn->prepare("SELECT id, name FROM products WHERE id = ? AND seller_id = ?");
$stmt->execute([$productId, $seller['id']]);
$product = $stmt->fetch();
if (!$product)
    exit('Producto no encontrado o sin permiso');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    // Eliminar producto (las FK en ON DELETE CASCADE eliminarán imágenes, inventario, etc.)
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    header('Location: add_product.php?deleted=1');
    exit;
}
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-body text-center">
            <h3>¿Eliminar "
                <?php echo htmlspecialchars($product['name']); ?>"?
            </h3>
            <p>Esta acción es irreversible.</p>
            <form method="POST">
                <button type="submit" name="confirm_delete" class="btn btn-danger">Sí, eliminar</button>
                <a href="mis_productos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>