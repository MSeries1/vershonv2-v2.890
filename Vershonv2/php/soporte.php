<?php
require_once __DIR__ . '/../includes/header.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$userId = $_SESSION['user_id'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    if ($subject && $message) {
        $stmt = $conn->prepare("INSERT INTO support_tickets (user_id, subject, message) VALUES (?,?,?)");
        $stmt->execute([$userId, $subject, $message]);
        $msg = '<div class="alert alert-success">Ticket enviado. Te responderemos pronto.</div>';
    }
}

$tickets = $conn->prepare("SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC");
$tickets->execute([$userId]);
$ticketList = $tickets->fetchAll();
?>
<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-headset me-2"></i>Soporte</h2>
    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white"><i class="bi bi-chat-dots"></i> Nuevo ticket</div>
                <div class="card-body">
                    <form method="POST">
                        <input name="subject" class="form-control mb-2" placeholder="Asunto" required>
                        <textarea name="message" class="form-control mb-2" rows="4"
                            placeholder="Describe tu problema..." required></textarea>
                        <button type="submit" class="btn btn-danger w-100">Enviar ticket</button>
                    </form>
                    <?php echo $msg; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <h5>Mis tickets</h5>
            <?php if (empty($ticketList)): ?>
                <p class="text-muted">No tienes tickets abiertos.</p>
            <?php else: ?>
                <ul class="list-group">
                    <?php foreach ($ticketList as $t): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>
                                    <?php echo htmlspecialchars($t['subject']); ?>
                                </strong>
                                <br><small class="text-muted">
                                    <?php echo date('d/m/Y', strtotime($t['created_at'])); ?>
                                </small>
                            </div>
                            <span class="badge bg-<?php echo $t['status'] == 'open' ? 'warning' : 'success'; ?>">
                                <?php echo $t['status']; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>