<?php
session_start();
require_once __DIR__ . '/../includes/header.php';
// Redirigir si no hay sesión
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];
$sellerId = null;
$isSeller = false;

// Verificar si el usuario es un vendedor activo
$stmt = $conn->prepare("SELECT id FROM sellers WHERE user_id = ?");
$stmt->execute([$userId]);
$seller = $stmt->fetch();
if ($seller) {
    $isSeller = true;
    $sellerId = $seller['id'];
}

// Procesar acción de convertirse en vendedor
if (isset($_POST['become_seller'])) {
    $storeName = trim($_POST['store_name']);
    if (!empty($storeName)) {
        $stmt = $conn->prepare("INSERT INTO sellers (user_id, store_name) VALUES (?, ?)");
        $stmt->execute([$userId, $storeName]);
        header('Location: add_product.php');
        exit;
    }
}

$msg = '';

// Procesar la subida del producto
if ($isSeller && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $quantity = intval($_POST['quantity']);

    $uploadedPaths = [];

    // Lógica para procesar múltiples imágenes
    if (isset($_FILES['product_images'])) {
        $files = $_FILES['product_images'];
        $target_dir = __DIR__ . '/../uploads/';

        // Crear carpeta si no existe
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $new_filename = uniqid('prod_', true) . '.' . $extension;
                $target_file = $target_dir . $new_filename;

                if (move_uploaded_file($files['tmp_name'][$i], $target_file)) {
                    $uploadedPaths[] = 'uploads/' . $new_filename;
                }
            }
        }
    }

    // Validación: Campos obligatorios y mínimo 2 imágenes
    if (!empty($name) && $price > 0 && count($uploadedPaths) >= 2) {
        try {
            $conn->beginTransaction();

            // 1. Insertar el producto principal
            $stmt = $conn->prepare("INSERT INTO products (seller_id, name, description, price, status) VALUES (?, ?, ?, ?, 'active')");
            $stmt->execute([$sellerId, $name, $description, $price]);
            $productId = $conn->lastInsertId();

            // 2. Insertar en el inventario
            $stmt = $conn->prepare("INSERT INTO inventory (product_id, quantity) VALUES (?, ?)");
            $stmt->execute([$productId, $quantity]);

            // 3. Insertar cada imagen subida en la tabla de imágenes
            $stmtImg = $conn->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
            foreach ($uploadedPaths as $path) {
                $stmtImg->execute([$productId, $path]);
            }

            // 4. Relacionar con la categoría si se seleccionó una
            if ($category_id > 0) {
                $stmtCat = $conn->prepare("INSERT INTO product_categories (product_id, category_id) VALUES (?, ?)");
                $stmtCat->execute([$productId, $category_id]);
            }

            $conn->commit();
            $msg = '<div class="alert alert-success">Producto añadido exitosamente con ' . count($uploadedPaths) . ' imágenes.</div>';
            addNotification($conn, $userId, 'Producto publicado', 'Tu producto "' . $name . '" ha sido publicado correctamente.');
        } catch (PDOException $e) {
            $conn->rollBack();
            $msg = '<div class="alert alert-danger"> Error en el sistema: ' . $e->getMessage() . '</div>';
        }
    } else {
        $msg = '<div class="alert alert-warning"> Debes completar los datos y subir al menos 3 imágenes.</div>';
    }
}

// Obtener categorías para el formulario
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-danger text-white py-3">
                    <h3 class="mb-0 fs-4"><i class="bi bi-plus-circle me-2"></i> Publicar nuevo producto</h3>
                </div>
                <div class="card-body p-4">
                    <?php echo $msg; ?>

                    <?php if (!$isSeller): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-shop-window display-1 text-muted"></i>
                            <h4 class="mt-3">¿Quieres empezar a vender?</h4>
                            <p class="text-muted">Activa tu perfil de vendedor para subir tus productos al catálogo.</p>
                            <form method="POST" class="mt-4">
                                <div class="mb-3 text-start mx-auto" style="max-width: 400px;">
                                    <label class="form-label fw-bold">Nombre de tu tienda</label>
                                    <input type="text" name="store_name" class="form-control form-control-lg"
                                        placeholder="Ej: Retro Gaming Store" required>
                                </div>
                                <button type="submit" name="become_seller" class="btn btn-primary btn-lg px-5">Activar
                                    tienda</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Nombre del producto *</label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Ej: Consola NES Original" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Descripción</label>
                                    <textarea name="description" class="form-control" rows="4"
                                        placeholder="Detalla el estado del producto..."></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Precio (MXN) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" name="price" class="form-control"
                                            placeholder="0.00" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Categoría</label>
                                    <select name="category_id" class="form-select">
                                        <option value="0">Sin categoría</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>">
                                                <?php echo htmlspecialchars($cat['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Imágenes del producto (Mínimo 2) *</label>
                                    <div class="input-group">
                                        <input type="file" name="product_images[]" class="form-control" multiple
                                            accept="image/*" required>
                                        <span class="input-group-text"><i class="bi bi-images"></i></span>
                                    </div>
                                    <small class="text-muted mt-1 d-block">Mantén presionada la tecla Ctrl (o Cmd en
                                        Mac) para seleccionar varias fotos.</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Cantidad disponible</label>
                                    <input type="number" name="quantity" value="1" min="1" class="form-control">
                                </div>

                                <div class="col-md-12 mt-4">
                                    <button type="submit" name="add_product"
                                        class="btn btn-danger w-100 py-3 fw-bold shadow-sm">
                                        <i class="bi bi-cloud-arrow-up me-2"></i> PUBLICAR PRODUCTO AHORA
                                    </button>
                                    <a href="mis_productos.php" class="btn btn-outline-secondary w-100 mt-2">Volver</a>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>