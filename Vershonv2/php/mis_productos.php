<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Verificar si es vendedor
$seller = $conn->prepare("SELECT id FROM sellers WHERE user_id = ?");
$seller->execute([$userId]);
$sellerData = $seller->fetch();
if (!$sellerData) {
    die("<div class='container py-5 alert alert-danger'>No tienes perfil de vendedor. Actívalo primero.</div>");
}
$sellerId = $sellerData['id'];

// Obtener productos del vendedor
$products = $conn->prepare("SELECT p.*, 
                           (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) as image,
                           COALESCE(i.quantity, 0) as stock
                           FROM products p
                           LEFT JOIN inventory i ON p.id = i.product_id
                           WHERE p.seller_id = ?
                           ORDER BY p.created_at DESC");
$products->execute([$sellerId]);
$productList = $products->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-shop me-2"></i>Mis Productos en Venta</h2>
        <a href="add_product.php" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Nuevo producto</a>
    </div>

    <?php if (empty($productList)): ?>
        <div class="alert alert-info">Aún no has publicado ningún producto.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($productList as $prod): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="<?php echo $prod['image'] ? (strpos($prod['image'], 'http') === 0 ? $prod['image'] : BASE_URL . $prod['image']) : 'https://placehold.co/600x600/e9c9b0/5a3e2b?text=No+Image'; ?>"
                            class="card-img-top" style="height: 250px; object-fit: cover;"
                            alt="<?php echo htmlspecialchars($prod['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold">
                                <?php echo htmlspecialchars($prod['name']); ?>
                            </h5>
                            <p class="text-muted small flex-grow-1">
                                <?php echo substr(htmlspecialchars($prod['description']), 0, 60) . '...'; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-danger fw-bold">$
                                    <?php echo number_format($prod['price'], 2); ?>
                                </span>
                                <span class="badge bg-secondary">Stock:
                                    <?php echo $prod['stock']; ?>
                                </span>
                            </div>
                            <div class="mt-3 d-flex gap-2">
                                <a href="edit_product.php?id=<?php echo $prod['id']; ?>"
                                    class="btn btn-sm btn-outline-primary flex-fill"><i class="bi bi-pencil"></i> Editar</a>
                                <a href="delete_product.php?id=<?php echo $prod['id']; ?>"
                                    class="btn btn-sm btn-outline-danger flex-fill"><i class="bi bi-trash"></i> Eliminar</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>