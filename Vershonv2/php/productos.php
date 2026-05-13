<?php
require_once __DIR__ . '/../includes/header.php';

$db2 = new Database();
$conn2 = $db2->getConnection();

// Obtener categorías para el filtro lateral
$catStmt = $conn2->query("SELECT id, name FROM categories ORDER BY name");
$categories = $catStmt->fetchAll();

// Construir la consulta con filtros dinámicos
$where = "WHERE p.status = 'active'";
$params = [];

// Búsqueda por texto
if (!empty($_GET['search'])) {
    $searchTerm = '%' . $_GET['search'] . '%';
    $where .= " AND (p.name LIKE :search OR p.description LIKE :search2)";
    $params['search'] = $searchTerm;
    $params['search2'] = $searchTerm;
}

// Filtro por categoría
if (!empty($_GET['category']) && is_numeric($_GET['category'])) {
    $where .= " AND EXISTS (SELECT 1 FROM product_categories pc WHERE pc.product_id = p.id AND pc.category_id = :cat)";
    $params['cat'] = (int) $_GET['category'];
}

// Filtro por precio
if (!empty($_GET['min_price']) && is_numeric($_GET['min_price'])) {
    $where .= " AND p.price >= :min_price";
    $params['min_price'] = (float) $_GET['min_price'];
}
if (!empty($_GET['max_price']) && is_numeric($_GET['max_price'])) {
    $where .= " AND p.price <= :max_price";
    $params['max_price'] = (float) $_GET['max_price'];
}

$sql = "SELECT p.id, p.name, p.price, p.description,
               (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) as image,
               COALESCE(AVG(r.rating), 0) as avg_rating
        FROM products p
        LEFT JOIN reviews r ON p.id = r.product_id
        $where
        GROUP BY p.id
        ORDER BY p.created_at DESC";

$stmt = $conn2->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<main class="container py-5">
    <div class="row">
        <!-- Sidebar de filtros -->
        <aside class="col-lg-3 mb-4">
            <form method="GET" action="productos.php" class="bg-light p-4 rounded">
                <h5 class="fw-bold">Filtros</h5>
                <!-- Búsqueda -->
                <div class="mb-3">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" class="form-control" id="search" name="search"
                        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                        placeholder="Nombre o descripción...">
                </div>
                <!-- Categoría -->
                <div class="mb-3">
                    <label for="category" class="form-label">Categoría</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">Todas</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Precio -->
                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <div class="input-group mb-2">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" name="min_price" placeholder="Mín"
                            value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                    </div>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" name="max_price" placeholder="Máx"
                            value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-danger w-100">Aplicar filtros</button>
                <a href="productos.php" class="btn btn-outline-secondary w-100 mt-2">Limpiar</a>
            </form>
        </aside>

        <!-- Grid de productos -->
        <section class="col-lg-9">
            <h1 class="section-title mb-4">Todos los Productos</h1>
            <div class="row g-4">
                <?php if (empty($products)): ?>
                    <div class="col-12 text-center">
                        <p>No se encontraron productos con esos filtros.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card product-card h-100 border-0 shadow-sm">
                                <img src="<?php echo $imgSrc = $product['image'] ? (strpos($product['image'], 'http') === 0 ? $product['image'] : BASE_URL . $product['image']) : 'https://placehold.co/600x600/e9c9b0/5a3e2b?text=No+Image'; ?>"
                                    class="card-img-top" style="height: 250px; object-fit: cover;"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <div class="rating-stars mb-2">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i
                                                class="bi bi-star<?php echo round($product['avg_rating']) >= $i ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="card-text small text-muted">
                                        <?php echo substr(htmlspecialchars($product['description']), 0, 60) . '...'; ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span
                                            class="product-price text-danger fw-bold">$<?php echo number_format($product['price'], 2); ?></span>
                                        <a href="view.php?id=<?php echo $product['id']; ?>"
                                            class="btn btn-outline-custom btn-sm">Ver más</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>