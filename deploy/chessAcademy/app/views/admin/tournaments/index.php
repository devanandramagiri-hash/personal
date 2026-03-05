<?php $csrf = $_SESSION['csrf_token'] ?? ''; ?>
<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-chess-king me-2"></i>Tournaments</div>
        <div class="page-subtitle"><?= count($tournaments) ?> tournaments total</div>
    </div>
    <a href="<?= base_url('admin/tournaments/create') ?>" class="btn-chess">
        <i class="fas fa-plus"></i> Create Tournament
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($tournaments)): ?>
            <div class="empty-state py-5">
                <div class="empty-icon">♟</div>
                <p class="fw-600">No tournaments yet</p>
                <a href="<?= base_url('admin/tournaments/create') ?>" class="btn-chess">Create First Tournament</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tournament</th>
                        <th>Type</th>
                        <th>Entry Fee</th>
                        <th>Dates</th>
                        <th>Participants</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tournaments as $t): ?>
                    <tr>
                        <td class="text-muted">#<?= $t['id'] ?></td>
                        <td>
                            <div class="fw-600"><?= e($t['title']) ?></div>
                            <div class="text-muted fs-xs"><?= truncate($t['description'], 60) ?></div>
                        </td>
                        <td>
                            <span class="tournament-badge <?= $t['tournament_type'] === 'Online' ? 'badge-online' : 'badge-offline' ?>">
                                <?= e($t['tournament_type']) ?>
                            </span>
                        </td>
                        <td class="fw-600"><?= formatCurrency($t['entry_fee']) ?></td>
                        <td>
                            <div class="fs-xs"><?= formatDate($t['start_date']) ?></div>
                            <div class="fs-xs text-muted">→ <?= formatDate($t['end_date']) ?></div>
                        </td>
                        <td>
                            <span class="fw-600"><?= $t['participant_count'] ?></span>
                            <span class="text-muted">/ <?= $t['max_participants'] ?></span>
                        </td>
                        <td>
                            <?php if ($t['is_active']): ?>
                                <span class="status-badge status-approved">Active</span>
                            <?php else: ?>
                                <span class="status-badge status-cancelled">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="<?= base_url('admin/tournaments/participants/' . $t['id']) ?>"
                                   class="btn btn-sm btn-outline-primary" title="View Participants">
                                    <i class="fas fa-users"></i>
                                </a>
                                <a href="<?= base_url('admin/tournaments/edit/' . $t['id']) ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Toggle Status -->
                                <form method="POST" action="<?= base_url('admin/tournaments/toggle') ?>" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf ?? '') ?>">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <button type="submit" class="btn btn-sm <?= $t['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>"
                                            title="<?= $t['is_active'] ? 'Disable' : 'Enable' ?>">
                                        <i class="fas fa-<?= $t['is_active'] ? 'toggle-off' : 'toggle-on' ?>"></i>
                                    </button>
                                </form>
                                <a href="<?= base_url('admin/tournaments/export/' . $t['id']) ?>"
                                   class="btn btn-sm btn-outline-info" title="Export CSV">
                                    <i class="fas fa-download"></i>
                                </a>
                                <!-- Delete -->
                                <form method="POST" action="<?= base_url('admin/tournaments/delete') ?>" class="d-inline"
                                      onsubmit="return confirm('Delete this tournament?')">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf ?? '') ?>">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

