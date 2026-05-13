<?php
require_once 'includes/header.php'; // ya incluye session_start y DB

// Obtener categorías para mostrarlas en la página principal
$db2 = new Database();
$conn2 = $db2->getConnection();
$categStmt = $conn2->query("SELECT id, name FROM categories ORDER BY name");
$categories = $categStmt->fetchAll();

// Productos recomendados (mejor puntuación media)
$recStmt = $conn2->prepare("
    SELECT p.id, p.name, p.price, 
           (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) as image,
           COALESCE(AVG(r.rating), 0) as avg_rating
    FROM products p
    LEFT JOIN reviews r ON p.id = r.product_id
    WHERE p.status = 'active'
    GROUP BY p.id
    ORDER BY avg_rating DESC
    LIMIT 8
");
$recStmt->execute();
$recommended = $recStmt->fetchAll();
?>

<main>
    <!-- Hero Section -->
    <section class="hero-modern">
        <div class="container">
            <h1 class="display-3 fw-bold">Encuentra tu ropa favorita aquí</h1>
            <p class="lead mb-4">Moda vintage, belleza y estilo auténtico para cada momento</p>
            <a href="./php/productos.php" class="btn btn-hero text-white fw-semibold">Explorar colección <i
                    class="bi bi-arrow-right-short"></i></a>
        </div>
    </section>

    <!-- Categorías -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-4">Explora por Categorías</h2>
            <div class="row g-4">
                <?php foreach ($categories as $cat): ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="php/productos.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                            <div class="card text-center border-0 shadow-sm p-3">
                                <div class="card-body">
                                    <h5 class="card-title text-dark"><?php echo htmlspecialchars($cat['name']); ?></h5>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Productos recomendados (por puntuación) -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">⭐ Recomendados por puntuación</h2>
            <div class="row g-4">
                <?php foreach ($recommended as $prod): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <img src="<?php echo htmlspecialchars($prod['image'] ?: 'https://placehold.co/600x600/e9c9b0/5a3e2b?text=No+Image'); ?>"
                                class="card-img-top" style="height: 250px; object-fit: cover;"
                                alt="<?php echo htmlspecialchars($prod['name']); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($prod['name']); ?></h5>
                                <div class="rating-stars mb-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo round($prod['avg_rating']) >= $i ? '-fill' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <h4 class="text-danger fw-bold mt-auto">$<?php echo number_format($prod['price'], 2); ?>
                                </h4>
                                <a href="php/view.php?id=<?php echo $prod['id']; ?>"
                                    class="btn btn-outline-custom btn-sm mt-2">Ver más</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($recommended)): ?>
                    <div class="col-12 text-center">
                        <p>No hay productos aún.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-4">¿Dudas o sugerencias? Contáctanos</h2>
            <form id="contactForm" class="bg-light p-4 rounded-4 shadow-sm">
                <!-- inputs similares a antes... -->
                <button type="submit" class="btn btn-danger w-100 py-2">Enviar mensaje <i
                        class="bi bi-send-fill"></i></button>
            </form>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>