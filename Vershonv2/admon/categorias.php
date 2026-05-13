<?php require_once 'header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cat'])) {
    $name = trim($_POST['name']);
    $parent = (int) $_POST['parent_id'];
    $conn->prepare("INSERT INTO categories (name, parent_id) VALUES (?, ?)")->execute([$name, $parent]);
    header('Location: categorias.php');
    exit;
}
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $name = $_GET['name'];
    $conn->prepare("UPDATE categories SET name = ? WHERE id = ?")->execute([$name, $id]);
    header('Location: categorias.php');
    exit;
}
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    header('Location: categorias.php');
    exit;
}

$categorias = $conn->query("SELECT c.*, p.name as parent_name FROM categories c LEFT JOIN categories p ON c.parent_id = p.id ORDER BY c.parent_id, c.name")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-tags"></i> Categorías</h2>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addCatModal"><i class="bi bi-plus-lg"></i>
        Nueva categoría</button>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría padre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categorias as $cat): ?>
            <tr>
                <td>
                    <?php echo $cat['id']; ?>
                </td>
                <td>
                    <form method="GET" class="d-inline">
                        <input type="hidden" name="edit" value="<?php echo $cat['id']; ?>">
                        <input type="text" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>"
                            class="form-control form-control-sm d-inline-block w-auto">
                        <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                    </form>
                </td>
                <td>
                    <?php echo $cat['parent_name'] ?: '—'; ?>
                </td>
                <td>
                    <a href="?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Eliminar categoría?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal fade" id="addCatModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5>Nueva categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control" placeholder="Nombre" required>
                <select name="parent_id" class="form-select mt-2">
                    <option value="0">Categoría principal</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_cat" class="btn btn-danger">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>