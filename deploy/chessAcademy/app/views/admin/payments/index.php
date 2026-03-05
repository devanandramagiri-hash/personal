<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-money-bill-wave me-2"></i>Payments</div>
        <div class="page-subtitle"><?= number_format($total) ?> total payment records</div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="<?= base_url('admin/payments') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fs-sm mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <?php foreach (['Pending', 'Approved', 'Rejected'] as $s): ?>
                        <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fs-sm mb-1">Tournament</label>
                <select name="tournament_id" class="form-select form-select-sm">
                    <option value="">All Tournaments</option>
                    <?php foreach ($tournaments as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= ($filters['tournament_id'] ?? 0) == $t['id'] ? 'selected' : '' ?>>
                            <?= e($t['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn-chess btn-sm w-100"><i class="fas fa-filter"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($payments)): ?>
            <div class="empty-state py-5">
                <div class="empty-icon">💳</div>
                <p>No payments found</p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Tournament</th>
                        <th>Amount</th>
                        <th>Screenshot</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                    <tr>
                        <td class="text-muted">#<?= $p['id'] ?></td>
                        <td>
                            <div class="fw-600"><?= e($p['user_name']) ?></div>
                            <div class="text-muted fs-xs"><?= e($p['user_email']) ?></div>
                        </td>
                        <td class="fs-sm"><?= e($p['tournament_title']) ?></td>
                        <td class="fw-700 text-success"><?= formatCurrency($p['amount']) ?></td>
                        <td>
                            <?php if ($p['screenshot_path']): ?>
                                <a href="<?= upload_url($p['screenshot_path']) ?>" target="_blank"
                                   class="btn btn-xs btn-outline-info">
                                    <i class="fas fa-image me-1"></i>View
                                </a>
                            <?php else: ?>
                                <span class="text-muted fs-xs">Not uploaded</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge status-<?= strtolower($p['status']) ?>"><?= $p['status'] ?></span>
                        </td>
                        <td class="fs-xs"><?= formatDateTime($p['created_at']) ?></td>
                        <td>
                            <?php if ($p['status'] === 'Pending'): ?>
                            <div class="d-flex gap-1">
                                <!-- Approve -->
                                <form method="POST" action="<?= base_url('admin/payments/approve/' . $p['id']) ?>"
                                      onsubmit="return confirmAction(this, 'Approve this payment?')">
                                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                                    <input type="hidden" name="admin_note" value="Payment verified">
                                    <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <!-- Reject -->
                                <button class="btn btn-sm btn-danger" title="Reject"
                                        onclick="rejectPayment(<?= $p['id'] ?>)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <?php elseif ($p['reviewed_by_name']): ?>
                                <span class="text-muted fs-xs">By <?= e($p['reviewed_by_name']) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?= paginateLinks($total, 20, $currentPage, base_url('admin/payments?status=' . ($filters['status'] ?? '') . '&tournament_id=' . ($filters['tournament_id'] ?? '') . '&page={page}')) ?>

        <?php endif; ?>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form method="POST" id="rejectForm">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-600">Reason (optional)</label>
                    <textarea name="admin_note" class="form-control" rows="3"
                              placeholder="Enter reason for rejection..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i>Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function rejectPayment(id) {
    const form = document.getElementById('rejectForm');
    form.action = '<?= base_url('admin/payments/reject/') ?>' + id;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function confirmAction(form, msg) {
    return confirm(msg);
}
</script>
