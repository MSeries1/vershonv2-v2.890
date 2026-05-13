<?php require_once 'header.php'; ?>

<?php
if (isset($_GET['close'])) {
    $tid = (int) $_GET['close'];
    $conn->prepare("UPDATE support_tickets SET status = 'closed' WHERE id = ?")->execute([$tid]);
    header('Location: tickets.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {
    $ticket_id = (int) $_POST['ticket_id'];
    $respuesta = trim($_POST['respuesta']);
    if ($respuesta) {
        // Aquí se podría guardar la respuesta en una tabla `ticket_responses`
        // Por ahora solo cerramos el ticket
        $conn->prepare("UPDATE support_tickets SET status = 'closed' WHERE id = ?")->execute([$ticket_id]);
        // Opcional: enviar correo al usuario
        header('Location: tickets.php?msg=respondido');
        exit;
    }
}

$tickets = $conn->query("
    SELECT t.*, u.name as user_name
    FROM support_tickets t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC
")->fetchAll();
?>

<div class="pb-3 mb-3 border-bottom">
    <h2><i class="bi bi-headset"></i> Tickets de Soporte</h2>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Respuesta enviada, ticket cerrado.</div>
<?php endif; ?>

<div class="list-group">
    <?php foreach ($tickets as $t): ?>
        <div class="list-group-item list-group-item-action mb-3 rounded-3 shadow-sm">
            <div class="d-flex justify-content-between">
                <h5 class="mb-1">
                    <?php echo htmlspecialchars($t['subject']); ?>
                    <span class="badge bg-<?php echo $t['status'] == 'open' ? 'warning' : 'secondary'; ?> ms-2">
                        <?php echo $t['status']; ?>
                    </span>
                </h5>
                <small>
                    <?php echo date('d/m/Y H:i', strtotime($t['created_at'])); ?>
                </small>
            </div>
            <p><strong>
                    <?php echo htmlspecialchars($t['user_name']); ?>:
                </strong>
                <?php echo nl2br(htmlspecialchars($t['message'])); ?>
            </p>
            <?php if ($t['status'] == 'open'): ?>
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse"
                    data-bs-target="#replyForm<?php echo $t['id']; ?>">Responder y cerrar</button>
                <div class="collapse mt-2" id="replyForm<?php echo $t['id']; ?>">
                    <form method="POST">
                        <input type="hidden" name="ticket_id" value="<?php echo $t['id']; ?>">
                        <textarea name="respuesta" class="form-control" rows="2"
                            placeholder="Escribe tu respuesta..."></textarea>
                        <button type="submit" name="reply" class="btn btn-sm btn-danger mt-2">Enviar respuesta</button>
                    </form>
                </div>
            <?php else: ?>
                <span class="text-muted small"><i class="bi bi-check-circle"></i> Ticket cerrado</span>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>