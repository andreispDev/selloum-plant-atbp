<?php
/*
 * admin/messages.php - Messages sent from the Contact page
 */

require_once 'includes/auth-check.php';

$messages = mysqli_fetch_all(
    mysqli_query($conn, 'SELECT * FROM messages ORDER BY created_at DESC'),
    MYSQLI_ASSOC
);

$pageTitle  = 'Messages';
$activePage = 'messages';
include 'includes/admin-header.php';
?>

<?php if (empty($messages)): ?>
    <div class="card"><p class="empty-text">No messages yet.</p></div>
<?php else: ?>
    <div class="message-list">
        <?php foreach ($messages as $message): ?>
            <article class="message-card <?= $message['is_read'] ? '' : 'is-unread' ?>" id="message-<?= (int) $message['id'] ?>">
                <div class="message-head">
                    <div>
                        <strong><?= e($message['name']) ?></strong>
                        <a href="mailto:<?= e($message['email']) ?>?subject=Re: <?= rawurlencode($message['subject']) ?>"><?= e($message['email']) ?></a>
                    </div>
                    <span class="text-muted"><?= date('M j, Y g:i A', strtotime($message['created_at'])) ?></span>
                </div>
                <h3><?= e($message['subject']) ?></h3>
                <p><?= nl2br(e($message['message'])) ?></p>
                <div class="action-buttons">
                    <?php if (!$message['is_read']): ?>
                        <button class="btn btn-small mark-read" data-id="<?= (int) $message['id'] ?>">Mark as read</button>
                    <?php endif; ?>
                    <button class="btn btn-small btn-danger delete-message" data-id="<?= (int) $message['id'] ?>">Delete</button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/admin-footer.php'; ?>
