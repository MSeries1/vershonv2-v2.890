<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}
$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

// Marcar como leída si se recibe por GET
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $stmt = $conn->prepare("UPDATE notifications SET read_status = 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['read'], $userId]);
    header('Location: notificaciones.php');
    exit;
}

$notif = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$notif->execute([$userId]);
$notifications = $notif->fetchAll();
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-bell-fill"></i> Mis Notificaciones</h2>
    <?php if (empty($notifications)): ?>
        <div class="alert alert-info">No tienes notificaciones.</div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($notifications as $n): ?>
                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-start 
                    <?php echo $n['read_status'] ? '' : 'list-group-item-primary'; ?>">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold">
                            <?php echo htmlspecialchars($n['title']); ?>
                        </div>
                        <?php echo nl2br(htmlspecialchars($n['message'])); ?>
                        <br><small class="text-muted">
                            <?php echo date('d/m/Y H:i', strtotime($n['created_at'])); ?>
                        </small>
                    </div>
                    <?php if (!$n['read_status']): ?>
                        <a href="?read=<?php echo $n['id']; ?>" class="btn btn-sm btn-outline-success">Marcar leída</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>