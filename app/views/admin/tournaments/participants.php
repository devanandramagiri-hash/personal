<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-users me-2"></i>Participants</div>
        <div class="page-subtitle"><?= e($tournament['title']) ?> – <?= count($participants) ?> registered</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/tournaments/export/' . $tournament['id']) ?>" class="btn-chess">
            <i class="fas fa-download"></i> Export CSV
        </a>
        <a href="<?= base_url('admin/tournaments') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($participants)): ?>
            <div class="empty-state py-5">
                <div class="empty-icon">👥</div>
                <p>No participants registered yet</p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Participant</th>
                        <th>Phone</th>
                        <th>Skill</th>
                        <th>Fee Paid</th>
                        <th>Payment</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($participants as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <div class="fw-600"><?= e($p['name']) ?></div>
                            <div class="text-muted fs-xs"><?= e($p['email']) ?></div>
                        </td>
                        <td><?= e($p['phone']) ?></td>
                        <td><span class="badge bg-secondary"><?= e($p['skill_level']) ?></span></td>
                        <td><?= formatCurrency($p['final_fee']) ?></td>
                        <td>
                            <?php if ($p['screenshot_path']): ?>
                                <a href="<?= upload_url($p['screenshot_path']) ?>" target="_blank"
                                   class="btn btn-xs btn-outline-info" title="View Screenshot">
                                    <i class="fas fa-image"></i>
                                </a>
                            <?php endif; ?>
                            <?php $ps = $p['payment_status'] ?? 'N/A'; ?>
                            <span class="status-badge status-<?= strtolower($ps) ?>"><?= $ps ?></span>
                        </td>
                        <td class="fs-xs"><?= formatDate($p['registered_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
