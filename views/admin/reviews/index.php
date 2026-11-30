<?php
ob_start();
$pageTitle   = 'Reviews';
$breadcrumbs = [
    ['title' => 'Reviews', 'url' => '']
];

// Star renderer helper — outputs filled/empty stars
function renderStars(int $rating, string $size = ''): string {
    $s = '';
    for ($i = 1; $i <= 5; $i++) {
        $color = $i <= $rating ? 'text-warning' : 'text-muted';
        $s .= '<i class="fas fa-star ' . $color . ($size ? ' ' . $size : '') . '" style="font-size:12px;"></i>';
    }
    return $s;
}
?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/reviews" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= empty($status) ? 'border-bottom border-primary border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-dark"><?= number_format($stats['total_reviews'] ?? 0) ?></div>
                    <div class="small text-muted">All Reviews</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/reviews?status=pending" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'pending' ? 'border-bottom border-warning border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-warning"><?= number_format($stats['pending_reviews'] ?? 0) ?></div>
                    <div class="small text-muted">Pending</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/reviews?status=approved" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'approved' ? 'border-bottom border-success border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-success"><?= number_format($stats['approved_reviews'] ?? 0) ?></div>
                    <div class="small text-muted">Approved</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <a href="<?= BASE_URL ?>/admin/reviews?status=rejected" class="text-decoration-none">
            <div class="card text-center border-0 shadow-sm h-100 <?= $status === 'rejected' ? 'border-bottom border-danger border-3' : '' ?>">
                <div class="card-body py-3">
                    <div class="fs-4 fw-bold text-danger"><?= number_format($stats['rejected_reviews'] ?? 0) ?></div>
                    <div class="small text-muted">Rejected</div>
                </div>
            </div>
        </a>
    </div>
    <!-- Average Rating -->
    <div class="col-12 col-md-6 col-xl">
        <div class="card text-center border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-warning d-flex align-items-center justify-content-center gap-1">
                    <i class="fas fa-star"></i>
                    <?= number_format($stats['avg_rating'] ?? 0, 1) ?>
                </div>
                <div class="small text-muted">Avg Rating</div>
                <!-- Mini bar chart -->
                <div class="mt-2">
                    <?php
                    $total = max(1, $stats['total_reviews'] ?? 1);
                    $bars  = [
                        5 => $stats['five_star']  ?? 0,
                        4 => $stats['four_star']  ?? 0,
                        3 => $stats['three_star'] ?? 0,
                        2 => $stats['two_star']   ?? 0,
                        1 => $stats['one_star']   ?? 0,
                    ];
                    foreach ($bars as $star => $count):
                        $pct = round(($count / $total) * 100);
                    ?>
                        <div class="d-flex align-items-center gap-1 mb-1" style="font-size:10px;">
                            <span class="text-muted" style="min-width:6px;"><?= $star ?></span>
                            <i class="fas fa-star text-warning" style="font-size:9px;"></i>
                            <div class="progress flex-grow-1" style="height:5px;">
                                <div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div>
                            </div>
                            <span class="text-muted" style="min-width:14px;"><?= $count ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <input type="search" name="search" class="form-control form-control-sm"
                       placeholder="Search product, customer or comment..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="pending"  <?= $status === 'pending'  ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Rating</label>
                <select name="rating" class="form-select form-select-sm">
                    <option value="">All Ratings</option>
                    <?php for ($r = 5; $r >= 1; $r--): ?>
                        <option value="<?= $r ?>" <?= (string)$rating === (string)$r ? 'selected' : '' ?>>
                            <?= $r ?> Star<?= $r > 1 ? 's' : '' ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="fas fa-search me-1"></i> Filter
                </button>
                <a href="<?= BASE_URL ?>/admin/reviews" class="btn btn-outline-secondary btn-sm flex-fill">
                    <i class="fas fa-times me-1"></i> Clear
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">
        Reviews
        <span class="badge bg-secondary ms-1"><?= count($reviews) ?></span>
    </h5>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="reviewsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reviews)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fas fa-star fa-2x mb-2 d-block opacity-25"></i>
                                No reviews found. Try adjusting your filters.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <tr id="review-row-<?= $review['id'] ?>">
                                <td><?= $review['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($review['product_image'])): ?>
                                            <img src="<?= BASE_URL ?>/public/images/products/<?= htmlspecialchars($review['product_image']) ?>"
                                                 class="img-thumbnail" width="40" height="40"
                                                 style="object-fit:cover;border-radius:6px;flex-shrink:0;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center"
                                                 style="width:40px;height:40px;border-radius:6px;border:1px solid #dee2e6;flex-shrink:0;">
                                                <i class="fas fa-tshirt text-muted small"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <strong class="small"><?= htmlspecialchars($review['product_name'] ?? '—') ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong class="small"><?= htmlspecialchars($review['user_name'] ?? '—') ?></strong>
                                    <?php if (!empty($review['user_email'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($review['user_email']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?= renderStars((int)$review['rating']) ?></div>
                                    <small class="text-muted"><?= $review['rating'] ?>/5</small>
                                </td>
                                <td style="max-width:220px;">
                                    <?php if (!empty($review['comment'])): ?>
                                        <span class="d-inline-block text-truncate" style="max-width:200px;"
                                              title="<?= htmlspecialchars($review['comment']) ?>">
                                            <?= htmlspecialchars($review['comment']) ?>
                                        </span>
                                        <button class="btn btn-link btn-sm p-0 ms-1"
                                                onclick="showComment(<?= $review['id'] ?>, <?= htmlspecialchars(json_encode($review['comment'])) ?>)"
                                                title="Read full comment">
                                            <i class="fas fa-expand-alt" style="font-size:11px;"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted small fst-italic">No comment</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'pending'  => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                    ];
                                    $sc = $statusColors[$review['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $sc ?>" id="status-badge-<?= $review['id'] ?>">
                                        <?= ucfirst($review['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('d M Y', strtotime($review['created_at'])) ?></small><br>
                                    <small class="text-muted"><?= date('h:i A', strtotime($review['created_at'])) ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <?php if ($review['status'] !== 'approved'): ?>
                                            <button onclick="updateStatus(<?= $review['id'] ?>, 'approve')"
                                                    class="btn btn-sm btn-outline-success"
                                                    id="approve-btn-<?= $review['id'] ?>"
                                                    title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        <?php endif; ?>
                                        <?php if ($review['status'] !== 'rejected'): ?>
                                            <button onclick="updateStatus(<?= $review['id'] ?>, 'reject')"
                                                    class="btn btn-sm btn-outline-warning"
                                                    id="reject-btn-<?= $review['id'] ?>"
                                                    title="Reject">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button onclick="deleteReview(<?= $review['id'] ?>)"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Read Full Comment Modal -->
<div class="modal fade" id="commentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-comment me-2"></i>Full Review Comment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="commentText" class="p-3 bg-light rounded" style="line-height:1.7;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/admin.php';
?>

<script>
$(document).ready(function () {
    $('#reviewsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [1, 4, 7] }
        ]
    });
});

// ── Status update (approve / reject) ────────────────────────────────────────
function updateStatus(id, action) {
    const label = action === 'approve' ? 'approve' : 'reject';
    if (!confirm('Are you sure you want to ' + label + ' this review?')) return;

    fetch(`<?= BASE_URL ?>/admin/reviews/${id}/${action}`, { method: 'POST' })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                const badge = document.getElementById('status-badge-' + id);
                const colorMap = { approved: 'success', rejected: 'warning' };
                badge.className   = 'badge bg-' + (colorMap[res.new_status] || 'secondary');
                badge.textContent = res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1);

                // Hide the button that was just used
                const approveBtn = document.getElementById('approve-btn-' + id);
                const rejectBtn  = document.getElementById('reject-btn-'  + id);
                if (action === 'approve' && approveBtn) approveBtn.style.display = 'none';
                if (action === 'reject'  && rejectBtn)  rejectBtn.style.display  = 'none';
            } else {
                alert(res.message || 'Failed to update review');
            }
        })
        .catch(() => alert('Network error. Please try again.'));
}

// ── Delete ───────────────────────────────────────────────────────────────────
function deleteReview(id) {
    if (confirm('Are you sure you want to delete this review? This action cannot be undone.')) {
        window.location.href = '<?= BASE_URL ?>/admin/reviews/' + id + '/delete';
    }
}

// ── Full comment modal ────────────────────────────────────────────────────────
const commentModal = new bootstrap.Modal(document.getElementById('commentModal'));

function showComment(id, text) {
    document.getElementById('commentText').textContent = text;
    commentModal.show();
}
</script>