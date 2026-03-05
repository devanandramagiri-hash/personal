<div class="page-header">
    <div class="page-title"><i class="fas fa-list-alt me-2"></i>My Registrations</div>
    <a href="<?= base_url('user/tournaments') ?>" class="btn-chess">
        <i class="fas fa-plus"></i> Browse More
    </a>
</div>

<?php if (empty($registrations)): ?>
    <div class="empty-state">
        <div class="empty-icon">♟</div>
        <p class="fw-600">You haven't registered for any tournaments yet</p>
        <a href="<?= base_url('user/tournaments') ?>" class="btn-chess">Browse Tournaments</a>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($registrations as $reg): ?>
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center g-3">
                    <div class="col-md-5">
                        <div class="fw-700 fs-5 mb-1"><?= e($reg['tournament_title']) ?></div>
                        <div class="text-muted fs-sm">
                            📅 <?= formatDate($reg['start_date']) ?> → <?= formatDate($reg['end_date']) ?>
                            &nbsp;·&nbsp; <?= e($reg['tournament_type']) ?>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="text-muted fs-xs">Registration Status</div>
                        <span class="status-badge status-<?= strtolower($reg['registration_status']) ?>">
                            <?= $reg['registration_status'] ?>
                        </span>
                        <div class="text-muted fs-xs mt-1">Payment:
                            <?php $ps = $reg['payment_status'] ?? 'Not Submitted'; ?>
                            <span class="fw-600 <?= $ps === 'Approved' ? 'text-success' : ($ps === 'Rejected' ? 'text-danger' : 'text-warning') ?>">
                                <?= $ps ?>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-2 text-md-center">
                        <div class="text-muted fs-xs">Amount</div>
                        <div class="fw-700 text-gold"><?= formatCurrency($reg['final_fee']) ?></div>
                        <?php if ($reg['discount_amount'] > 0): ?>
                            <div class="text-success fs-xs">Saved <?= formatCurrency($reg['discount_amount']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-2 text-md-end">
                        <div class="d-flex flex-column gap-1">
                            <?php if (in_array($reg['payment_status'] ?? '', ['', null]) && $reg['registration_status'] !== 'Cancelled'): ?>
                                <!-- Upload Screenshot -->
                                <button class="btn btn-sm btn-chess" onclick="showUpload(<?= $reg['id'] ?>, <?= $reg['final_fee'] ?>, '<?= e($reg['tournament_title']) ?>')">
                                    <i class="fas fa-upload"></i> Upload Proof
                                </button>
                            <?php elseif ($reg['payment_status'] === 'Pending'): ?>
                                <button class="btn btn-sm btn-outline-warning" onclick="showUpload(<?= $reg['id'] ?>, <?= $reg['final_fee'] ?>, '<?= e($reg['tournament_title']) ?>')">
                                    <i class="fas fa-redo"></i> Re-upload
                                </button>
                            <?php elseif ($reg['payment_status'] === 'Approved' && !empty($reg['payment_id'])): ?>
                                <a href="<?= base_url('user/payment/receipt/' . $reg['payment_id']) ?>"
                                   class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-receipt"></i> Receipt
                                </a>
                            <?php endif; ?>

                            <?php if (!empty($reg['screenshot_path'])): ?>
                                <a href="<?= upload_url($reg['screenshot_path']) ?>" target="_blank"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-image"></i> View Screenshot
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= base_url('user/payment/upload') ?>" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                <input type="hidden" name="registration_id" id="uploadRegId">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Payment Screenshot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="text-muted fs-sm mb-2">Tournament: <strong id="uploadTournamentName"></strong></div>
                        <div class="text-muted fs-sm mb-3">Amount: <strong id="uploadAmount" class="text-gold"></strong></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">UPI Transaction Reference (optional)</label>
                        <input type="text" name="upi_ref" class="form-control" placeholder="e.g. UPI123456789">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Payment Screenshot <span class="text-danger">*</span></label>
                        <div class="upload-zone" id="uploadZone">
                            <div class="upload-icon">📸</div>
                            <p class="mb-1 fw-600">Click to upload or drag & drop</p>
                            <p class="text-muted fs-xs">JPG, PNG, PDF · Max 5MB</p>
                            <input type="file" name="screenshot" id="screenshotFile"
                                   accept=".jpg,.jpeg,.png,.pdf" required
                                   style="position:absolute;inset:0;opacity:0;cursor:pointer;">
                        </div>
                        <div id="filePreview" class="mt-2 fs-sm text-muted d-none"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-chess"><i class="fas fa-upload"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showUpload(regId, amount, tournamentName) {
    document.getElementById('uploadRegId').value = regId;
    document.getElementById('uploadTournamentName').textContent = tournamentName;
    document.getElementById('uploadAmount').textContent = '₹' + parseFloat(amount).toFixed(2);
    new bootstrap.Modal(document.getElementById('uploadModal')).show();
}

document.getElementById('screenshotFile').addEventListener('change', function() {
    const preview = document.getElementById('filePreview');
    if (this.files[0]) {
        preview.textContent = '✓ ' + this.files[0].name + ' (' + (this.files[0].size / 1024).toFixed(1) + ' KB)';
        preview.className = 'mt-2 fs-sm text-success';
    }
});
</script>
