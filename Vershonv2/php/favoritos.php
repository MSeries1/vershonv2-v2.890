<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Obtener wishlist con datos del producto
$items = $conn->prepare("SELECT w.id as wish_id, p.id, p.name, p.price, 
                                 (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) as image
                          FROM wishlist w 
                          JOIN products p ON w.product_id = p.id 
                          WHERE w.user_id = ?");
$items->execute([$userId]);
$wishItems = $items->fetchAll();

// Eliminar favorito
if (isset($_GET['remove'])) {
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['remove'], $userId]);
    header('Location: favoritos.php');
    exit;
}
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-heart-fill text-danger me-2"></i>Mis Favoritos</h2>
    <?php if (empty($wishItems)): ?>
        <div class="alert alert-info">No tienes productos en tu lista de deseos.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($wishItems as $item): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="<?php echo $item['image'] ? (strpos($item['image'], 'http') === 0 ? $item['image'] : BASE_URL . $item['image']) : 'https://placehold.co/600x600/e9c9b0/5a3e2b?text=No+Image'; ?>"
                            class="card-img-top" style="height: 250px; object-fit: cover;"
                            alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </h6>
                            <p class="text-danger fw-bold">$
                                <?php echo number_format($item['price'], 2); ?>
                            </p>
                            <div class="mt-auto d-flex justify-content-between">
                                <a href="view.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary"><i
                                        class="bi bi-eye"></i> Ver</a>
                                <a href="?remove=<?php echo $item['wish_id']; ?>" class="btn btn-sm btn-outline-danger"><i
                                        class="bi bi-trash"></i> Quitar</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>