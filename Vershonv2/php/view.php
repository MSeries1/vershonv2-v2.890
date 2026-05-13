<?php
session_start();
require_once __DIR__ . '/../includes/header.php';

$db = new Database();
$conn = $db->getConnection();
$productId = $_GET['id'] ?? 0;
$product = null;
$allImages = [];
$error = null;
$isFavorited = false;
$userId = $_SESSION['user_id'] ?? null;

if ($productId) {
    try {
        // 1. Obtener datos del producto y vendedor
        $stmt = $conn->prepare("SELECT p.*, u.name as seller_name FROM products p 
                                LEFT JOIN sellers s ON p.seller_id = s.id 
                                LEFT JOIN users u ON s.user_id = u.id 
                                WHERE p.id = ? AND p.status = 'active'");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product) {
            // 2. Obtener todas las imágenes del producto
            $stmtImg = $conn->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
            $stmtImg->execute([$productId]);
            $allImages = $stmtImg->fetchAll(PDO::FETCH_COLUMN);

            // Si no hay imágenes en la tabla, usamos la por defecto
            if (empty($allImages)) {
                $allImages[] = 'https://placehold.co/600x600/e9c9b0/5a3e2b?text=Sin+Imagen';
            }

            // 3. Verificar si está en favoritos (solo si el usuario está logueado)
            if ($userId) {
                $stmtFav = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
                $stmtFav->execute([$userId, $productId]);
                $isFavorited = $stmtFav->fetch() ? true : false;
            }
        } else {
            $error = "Producto no encontrado.";
        }
    } catch (PDOException $e) {
        $error = "Error al cargar detalle: " . $e->getMessage();
    }
} else {
    $error = "ID de producto inválido.";
}
?>

<main class="container py-5">
    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm">
            <?php echo $error; ?>
        </div>
        <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
    <?php else: ?>
        <div class="row g-5">
            <div class="col-md-6">
                <!-- Galería de Imágenes -->
                <div class="position-relative">
                    <img id="mainImage"
                        src="<?php echo (strpos($allImages[0], 'http') === 0) ? $allImages[0] : BASE_URL . $allImages[0]; ?>"
                        class="detail-img w-100 rounded-4 shadow-sm"
                        style="max-height:550px; object-fit:cover; cursor:pointer;" onclick="openModal(this.src)">
                </div>

                <div class="mt-3 d-flex gap-2 overflow-auto pb-2">
                    <?php foreach ($allImages as $img):
                        // Creamos la ruta correcta para cada miniatura
                        $thumbSrc = (strpos($img, 'http') === 0) ? $img : BASE_URL . $img;
                        ?>
                        <img src="<?php echo $thumbSrc; ?>" class="img-thumbnail rounded-3"
                            style="width:85px; height:85px; object-fit:cover; cursor:pointer;"
                            onclick="document.getElementById('mainImage').src=this.src">
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- Información del Producto -->
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                        <li class="breadcrumb-item active">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </li>
                    </ol>
                </nav>

                <h1 class="display-5 fw-bold text-dark">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>
                <p class="text-muted">Vendido por: <span class="fw-bold text-primary">
                        <?php echo htmlspecialchars($product['seller_name'] ?: 'Nostalgia Shop'); ?>
                    </span></p>

                <h2 class="text-danger fw-bold my-4">$
                    <?php echo number_format($product['price'], 2); ?> <small class="fs-6 text-muted">MXN</small>
                </h2>

                <div class="card border-0 bg-white shadow-sm mb-4">
                    <div class="card-body">
                        <p class="lead mb-0" style="font-size: 1rem; color: #555;">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="fw-bold mb-2">Cantidad a comprar:</label>
                    <select class="form-select w-25" id="qtySelect">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <!-- Botones de Acción -->
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <!-- Wishlist -->
                    <form method="POST" action="wishlist_action.php" class="d-inline">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="btn btn-outline-danger btn-lg px-4">
                            <i class="bi bi-heart<?php echo $isFavorited ? '-fill' : ''; ?>"></i> Favorito
                        </button>
                    </form>

                    <!-- Añadir al carrito -->
                    <button class="btn btn-primary btn-lg px-4" onclick="addToCart(<?php echo $product['id']; ?>)">
                        <i class="bi bi-cart-plus"></i> Añadir al carrito
                    </button>

                    <!-- PayPal / Checkout -->
                    <a href="checkout.php?product_id=<?php echo $product['id']; ?>&qty=1"
                        class="btn btn-warning btn-lg px-4 fw-bold">
                        <i class="bi bi-paypal">
                            <script
                                src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&components=buttons"></script>
                        </i> Comprar ahora
                    </a>
                </div>

                <button class="btn btn-link text-decoration-none p-0 text-secondary" onclick="history.back()">
                    <i class="bi bi-arrow-left"></i> Volver a la lista
                </button>
            </div>
        </div>
    <?php endif; ?>
    <!-- SECCIÓN DE RESEÑAS -->
    <section class="mt-5">
        <h3 class="border-bottom pb-2">Opiniones de clientes</h3>
        <?php
        // Obtener reseñas del producto
        $revStmt = $conn->prepare("
        SELECT r.*, u.name 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        WHERE r.product_id = ? 
        ORDER BY r.created_at DESC
    ");
        $revStmt->execute([$productId]);
        $reviews = $revStmt->fetchAll();
        ?>
        <div class="mt-3">
            <?php if (empty($reviews)): ?>
                <p class="text-muted">Aún no hay reseñas para este producto. Sé el primero en opinar.</p>
            <?php else: ?>
                <?php foreach ($reviews as $rev): ?>
                    <div class="card mb-3 border-0 bg-light">
                        <div class="card-body py-2">
                            <div class="d-flex justify-content-between">
                                <strong>
                                    <?php echo htmlspecialchars($rev['name']); ?>
                                </strong>
                                <div>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo $rev['rating'] >= $i ? '-fill' : ''; ?> text-warning"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="mb-0">
                                <?php echo nl2br(htmlspecialchars($rev['comment'])); ?>
                            </p>
                            <small class="text-muted">
                                <?php echo date('d/m/Y', strtotime($rev['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (isLoggedIn()): ?>
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Deja tu reseña</div>
                <div class="card-body">
                    <form method="POST" action="add_review.php">
                        <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                        <div class="mb-3">
                            <label class="form-label">Puntuación</label>
                            <select name="rating" class="form-select w-auto" required>
                                <option value="5">⭐⭐⭐⭐⭐ 5 estrellas</option>
                                <option value="4">⭐⭐⭐⭐☆ 4 estrellas</option>
                                <option value="3">⭐⭐⭐☆☆ 3 estrellas</option>
                                <option value="2">⭐⭐☆☆☆ 2 estrellas</option>
                                <option value="1">⭐☆☆☆☆ 1 estrella</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comentario</label>
                            <textarea name="comment" rows="3" class="form-control" placeholder="Cuéntanos tu experiencia..."
                                required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger">Publicar reseña</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info mt-3">
                <a href="<?php echo BASE_URL; ?>php/login.php">Inicia sesión</a> para calificar y comentar este producto.
            </div>
        <?php endif; ?>
    </section>
</main>

<!-- Modal para zoom de imagen -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 text-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                    data-bs-dismiss="modal"></button>
                <img id="modalImage" src="" class="img-fluid rounded-3 shadow-lg">
            </div>
        </div>
    </div>
</div>

<script>
    // Función para abrir el modal de zoom
    function openModal(src) {
        const myModal = new bootstrap.Modal(document.getElementById('imageModal'));
        document.getElementById('modalImage').src = src;
        myModal.show();
    }

    // Función para añadir al carrito vía AJAX
    function addToCart(productId) {
        let qty = document.getElementById('qtySelect').value;
        fetch('add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + productId + '&quantity=' + qty
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ¡Genial! Producto añadido al carrito.');
                    location.reload(); // para actualizar el contador
                } else {
                    if (data.redirect) {
                        if (confirm('❌ ' + data.message + ' ¿Deseas iniciar sesión ahora?')) {
                            window.location.href = data.redirect;
                        }
                    } else {
                        alert('❌ ' + data.message);
                    }
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error de conexión');
            });
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>