<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-plus-circle me-2"></i>Create Tournament</div>
        <div class="page-subtitle">Set up a new chess tournament</div>
    </div>
    <a href="<?= base_url('admin/tournaments') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_url('admin/tournaments/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-600">Tournament Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Open Chess Championship 2026"
                           value="<?= e($_POST['title'] ?? '') ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-600">Description <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Describe the tournament rules, prizes, etc."><?= e($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-600">Entry Fee (₹) <span class="text-danger">*</span></label>
                    <input type="number" name="entry_fee" class="form-control" step="0.01" min="0"
                           value="<?= e($_POST['entry_fee'] ?? '0') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-600">Max Participants</label>
                    <input type="number" name="max_participants" class="form-control" min="2"
                           value="<?= e($_POST['max_participants'] ?? '50') ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-600">Tournament Type</label>
                    <select name="tournament_type" class="form-select">
                        <option value="Online" <?= ($_POST['tournament_type'] ?? '') === 'Online' ? 'selected' : '' ?>>Online</option>
                        <option value="Offline" <?= ($_POST['tournament_type'] ?? '') === 'Offline' ? 'selected' : '' ?>>Offline</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control"
                           value="<?= e($_POST['start_date'] ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control"
                           value="<?= e($_POST['end_date'] ?? '') ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-600">UPI ID for Payments</label>
                    <input type="text" name="upi_id" class="form-control" placeholder="yourname@upi"
                           value="<?= e($_POST['upi_id'] ?? UPI_MERCHANT_ID) ?>">
                    <div class="form-text">Participants will scan/use this UPI ID to make payment.</div>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                               <?= isset($_POST['is_active']) || !isset($_POST['title']) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-600" for="isActive">Active (visible to users)</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn-chess">
                    <i class="fas fa-save"></i> Create Tournament
                </button>
                <a href="<?= base_url('admin/tournaments') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
