<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-plus-circle me-2"></i>Create Discount Code</div>
    </div>
    <a href="<?= base_url('admin/discounts') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card" style="max-width:640px;">
    <div class="card-body">
        <form method="POST" action="<?= base_url('admin/discounts/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-600">Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" placeholder="e.g. CHESS20"
                           value="<?= e($_POST['code'] ?? '') ?>"
                           pattern="[A-Za-z0-9_\-]{3,20}" title="3-20 alphanumeric characters" required>
                    <div class="form-text">Uppercase alphanumeric (3-20 chars)</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">Discount Type <span class="text-danger">*</span></label>
                    <select name="discount_type" class="form-select" id="discountType">
                        <option value="Flat" <?= ($_POST['discount_type'] ?? '') === 'Flat' ? 'selected' : '' ?>>Flat (₹)</option>
                        <option value="Percentage" <?= ($_POST['discount_type'] ?? '') === 'Percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">Value <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text" id="discountSymbol">₹</span>
                        <input type="number" name="value" class="form-control" step="0.01" min="0.01"
                               value="<?= e($_POST['value'] ?? '') ?>" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">Max Usage Limit</label>
                    <input type="number" name="max_usage" class="form-control" min="1"
                           value="<?= e($_POST['max_usage'] ?? '100') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">Expiry Date <span class="text-danger">*</span></label>
                    <input type="date" name="expiry_date" class="form-control"
                           value="<?= e($_POST['expiry_date'] ?? '') ?>"
                           min="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">Applicable Tournament</label>
                    <select name="tournament_id" class="form-select">
                        <option value="">All Tournaments</option>
                        <?php foreach ($tournaments as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= ($_POST['tournament_id'] ?? '') == $t['id'] ? 'selected' : '' ?>>
                                <?= e($t['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                               <?= !isset($_POST['code']) || isset($_POST['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-600" for="isActive">Active immediately</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn-chess"><i class="fas fa-save"></i> Create Code</button>
                <a href="<?= base_url('admin/discounts') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('discountType').addEventListener('change', function() {
    document.getElementById('discountSymbol').textContent = this.value === 'Percentage' ? '%' : '₹';
});
</script>
