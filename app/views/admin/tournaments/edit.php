<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-edit me-2"></i>Edit Tournament</div>
        <div class="page-subtitle"><?= e($tournament['title']) ?></div>
    </div>
    <a href="<?= base_url('admin/tournaments') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?= base_url('admin/tournaments/update') ?>">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <input type="hidden" name="id" value="<?= $tournament['id'] ?>">

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-600">Tournament Title</label>
                    <input type="text" name="title" class="form-control"
                           value="<?= e($tournament['title']) ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-600">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?= e($tournament['description']) ?></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-600">Entry Fee (₹)</label>
                    <input type="number" name="entry_fee" class="form-control" step="0.01" min="0"
                           value="<?= e($tournament['entry_fee']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-600">Max Participants</label>
                    <input type="number" name="max_participants" class="form-control" min="2"
                           value="<?= e($tournament['max_participants']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-600">Tournament Type</label>
                    <select name="tournament_type" class="form-select">
                        <option value="Online" <?= $tournament['tournament_type'] === 'Online' ? 'selected' : '' ?>>Online</option>
                        <option value="Offline" <?= $tournament['tournament_type'] === 'Offline' ? 'selected' : '' ?>>Offline</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">Start Date</label>
                    <input type="date" name="start_date" class="form-control"
                           value="<?= e($tournament['start_date']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-600">End Date</label>
                    <input type="date" name="end_date" class="form-control"
                           value="<?= e($tournament['end_date']) ?>">
                </div>

                <div class="col-12">
                    <label class="form-label fw-600">UPI ID</label>
                    <input type="text" name="upi_id" class="form-control"
                           value="<?= e($tournament['upi_id']) ?>">
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                               <?= $tournament['is_active'] ? 'checked' : '' ?>>
                        <label class="form-check-label fw-600" for="isActive">Active</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn-chess"><i class="fas fa-save"></i> Save Changes</button>
                <a href="<?= base_url('admin/tournaments') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
