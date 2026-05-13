<?php
session_start();
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Verificar que sea vendedor
$stmt = $conn->prepare("SELECT id FROM sellers WHERE user_id = ?");
$stmt->execute([$userId]);
$seller = $stmt->fetch();
if (!$seller) {
    die("Acceso denegado. Activa tu cuenta de vendedor.");
}
$sellerId = $seller['id'];

$productId = $_GET['id'] ?? 0;
if (!$productId) {
    die("Producto no especificado.");
}

// Verificar que el producto pertenezca a este vendedor
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
$stmt->execute([$productId, $sellerId]);
$product = $stmt->fetch();
if (!$product) {
    die("Producto no encontrado o no tienes permiso.");
}

// Obtener categorías y la imagen actual
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$imgStmt = $conn->prepare("SELECT image_url FROM product_images WHERE product_id = ? LIMIT 1");
$imgStmt->execute([$productId]);
$currentImage = $imgStmt->fetchColumn();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $quantity = intval($_POST['quantity']);

    // Manejo de imagen (nueva subida o URL)
    $image_url = trim($_POST['image_url'] ?? '');
    $uploaded_image = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = __DIR__ . '/../uploads/';
        if (!is_dir($target_dir))
            mkdir($target_dir, 0755, true);
        $extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid('prod_', true) . '.' . $extension;
        $target_file = $target_dir . $new_filename;
        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
            $uploaded_image = 'uploads/' . $new_filename;
        }
    }
    $final_image = $uploaded_image ?: $image_url;

    if ($name && $price > 0) {
        try {
            $conn->beginTransaction();
            // Actualizar producto
            $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, status='active' WHERE id=? AND seller_id=?");
            $stmt->execute([$name, $description, $price, $productId, $sellerId]);
            // Actualizar inventario
            $stmt = $conn->prepare("UPDATE inventory SET quantity=? WHERE product_id=?");
            $stmt->execute([$quantity, $productId]);
            // Actualizar imagen (si se proporcionó una nueva)
            if ($final_image && $final_image !== $currentImage) {
                // Eliminar imagen anterior de la carpeta si es un archivo local
                if ($currentImage && file_exists('../' . $currentImage)) {
                    unlink('../' . $currentImage);
                }
                // Reemplazar en la BD (podría actualizar o insertar; aquí actualizamos el primer registro)
                $stmt = $conn->prepare("UPDATE product_images SET image_url=? WHERE product_id=? LIMIT 1");
                $stmt->execute([$final_image, $productId]);
                if ($stmt->rowCount() == 0) {
                    // Si no había imagen, insertar
                    $stmt = $conn->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                    $stmt->execute([$productId, $final_image]);
                }
            }
            // Actualizar categoría (eliminar/insertar relación)
            $conn->exec("DELETE FROM product_categories WHERE product_id = $productId");
            if ($category_id) {
                $stmt = $conn->prepare("INSERT INTO product_categories (product_id, category_id) VALUES (?, ?)");
                $stmt->execute([$productId, $category_id]);
            }
            $conn->commit();
            $msg = '<div class="alert alert-success">Producto actualizado correctamente.</div>';
        } catch (PDOException $e) {
            $conn->rollBack();
            $msg = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    } else {
        $msg = '<div class="alert alert-warning">Campos obligatorios incompletos.</div>';
    }
}
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Editar producto</h3>
                </div>
                <div class="card-body">
                    <?php echo $msg; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="name" class="form-control"
                                value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" class="form-control"
                                rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                value="<?php echo $product['price']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="category_id" class="form-select">
                                <option value="0">Sin categoría</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($currentCat) && $currentCat == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Imagen actual:</label>
                            <?php if ($currentImage): ?>
                                <img src="<?php echo htmlspecialchars(getImageUrl($currentImage)); ?>"
                                    class="img-thumbnail mb-2" style="max-height:150px;">
                            <?php else: ?>
                                <p>Sin imagen</p>
                            <?php endif; ?>
                            <div class="input-group">
                                <span class="input-group-text">URL</span>
                                <input type="url" name="image_url" class="form-control" placeholder="Nueva URL">
                            </div>
                            <div class="mt-2">
                                <label class="form-label">O sube un archivo</label>
                                <input type="file" class="form-control" name="product_image" accept="image/*">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cantidad en inventario</label>
                            <?php
                            $invStmt = $conn->prepare("SELECT quantity FROM inventory WHERE product_id = ?");
                            $invStmt->execute([$productId]);
                            $quantity = $invStmt->fetchColumn();
                            ?>
                            <input type="number" name="quantity" class="form-control"
                                value="<?php echo $quantity ?? 0; ?>">
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2">Guardar cambios</button>
                        <a href="mis_productos.php" class="btn btn-outline-secondary w-100 mt-2">Volver</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>