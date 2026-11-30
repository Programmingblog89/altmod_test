<?php 
$pageCss = ['admin-style', 'admin-contact'];
ob_start(); 
?>

<div class="admin-page-header">
    <h1 class="admin-page-title">Contact Messages</h1>
</div>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Status Tabs -->
<div class="contact-tabs">
    <a href="<?= BASE_URL ?>/admin/contact?status=new" 
       class="contact-tab <?= $activeStatus === 'new' ? 'active' : '' ?>">
        New
        <span class="contact-tab-badge"><?= $counts['new'] ?></span>
    </a>
    <a href="<?= BASE_URL ?>/admin/contact?status=in_progress" 
       class="contact-tab <?= $activeStatus === 'in_progress' ? 'active' : '' ?>">
        In Progress
        <span class="contact-tab-badge"><?= $counts['in_progress'] ?></span>
    </a>
    <a href="<?= BASE_URL ?>/admin/contact?status=resolved" 
       class="contact-tab <?= $activeStatus === 'resolved' ? 'active' : '' ?>">
        Resolved
        <span class="contact-tab-badge"><?= $counts['resolved'] ?></span>
    </a>
</div>

<!-- Message List -->
<div class="contact-message-list">
    <?php if (empty($messages)): ?>
        <div class="contact-empty">
            <p>No messages in this category.</p>
        </div>
    <?php else: ?>
        <?php foreach ($messages as $msg): ?>
            <div class="contact-message-card">
                <div class="contact-message-header">
                    <div class="contact-message-sender">
                        <strong><?= htmlspecialchars($msg['full_name']) ?></strong>
                        <span class="contact-message-date"><?= date('d M Y, h:i A', strtotime($msg['created_at'])) ?></span>
                    </div>
                    <div class="contact-message-status status-<?= $msg['status'] ?>">
                        <?= ucfirst(str_replace('_', ' ', $msg['status'])) ?>
                    </div>
                </div>

                <div class="contact-message-meta">
                    <span><i class="bi bi-envelope"></i> <?= htmlspecialchars($msg['email']) ?></span>
                    <span><i class="bi bi-telephone"></i> <?= htmlspecialchars($msg['phone']) ?></span>
                    <span><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($msg['city']) ?></span>
                </div>

                <div class="contact-message-subject">
                    <strong>Subject:</strong> <?= htmlspecialchars($msg['subject']) ?>
                </div>

                <div class="contact-message-body">
                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                </div>

                <?php if ($msg['status'] === 'resolved'): ?>
                    <div class="contact-message-resolution">
                        <strong>Resolved via:</strong> <?= ucfirst($msg['resolved_via']) ?>
                        <?php if (!empty($msg['resolved_by_name'])): ?>
                            by <?= htmlspecialchars($msg['resolved_by_name']) ?>
                        <?php endif; ?>
                        <?php if (!empty($msg['resolved_at'])): ?>
                            on <?= date('d M Y, h:i A', strtotime($msg['resolved_at'])) ?>
                        <?php endif; ?>
                        <?php if (!empty($msg['admin_notes'])): ?>
                            <div class="contact-message-notes">
                                <strong>Notes:</strong> <?= nl2br(htmlspecialchars($msg['admin_notes'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="contact-message-actions">

                    <?php if ($msg['status'] === 'new'): ?>
                        <form action="<?= BASE_URL ?>/admin/contact/<?= $msg['id'] ?>/in-progress" method="POST" class="d-inline">
                            <button type="submit" class="btn btn-sm btn-secondary">Mark In Progress</button>
                        </form>
                    <?php endif; ?>

                    <?php if ($msg['status'] !== 'resolved'): ?>
                        <button type="button" class="btn btn-sm btn-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#resolveModal<?= $msg['id'] ?>">
                            Resolve
                        </button>
                    <?php endif; ?>

                    <?php if ($msg['status'] === 'resolved'): ?>
                        <form action="<?= BASE_URL ?>/admin/contact/<?= $msg['id'] ?>/reopen" method="POST" class="d-inline">
                            <button type="submit" class="btn btn-sm btn-warning">Reopen</button>
                        </form>
                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>/admin/contact/<?= $msg['id'] ?>/delete" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this message permanently?');">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>

                </div>
            </div>

            <!-- Resolve Modal -->
            <?php if ($msg['status'] !== 'resolved'): ?>
            <div class="modal fade" id="resolveModal<?= $msg['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="<?= BASE_URL ?>/admin/contact/<?= $msg['id'] ?>/resolve" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Resolve Message</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <input type="hidden" name="current_status" value="<?= $activeStatus ?>">

                                <label class="form-label">Resolved Via <span class="text-danger">*</span></label>
                                <select name="resolved_via" class="form-select mb-3" required>
                                    <option value="">-- Select Method --</option>
                                    <option value="call">Call</option>
                                    <option value="whatsapp">WhatsApp</option>
                                    <option value="email">Email</option>
                                </select>

                                <label class="form-label">Admin Notes</label>
                                <textarea name="admin_notes" class="form-control" rows="4" 
                                          placeholder="Add resolution notes (optional). If method is Email, this will be sent to the customer."></textarea>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-dark">Mark Resolved</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>