<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-tag me-2"></i>Discount Codes</div>
        <div class="page-subtitle"><?= $stats['total'] ?> total · <?= $stats['active'] ?> active · <?= $stats['total_usage'] ?> times used</div>
    </div>
    <a href="<?= base_url('admin/discounts/create') ?>" class="btn-chess">
        <i class="fas fa-plus"></i> Create Code
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($codes)): ?>
            <div class="empty-state py-5">
                <div class="empty-icon">🎟</div>
                <p>No discount codes yet</p>
                <a href="<?= base_url('admin/discounts/create') ?>" class="btn-chess">Create First Code</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Tournament</th>
                        <th>Used / Limit</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($codes as $code): ?>
                    <tr>
                        <td>
                            <code class="fs-sm fw-700" style="background:var(--bg-primary);padding:.2em .5em;border-radius:4px;">
                                <?= e($code['code']) ?>
                            </code>
                        </td>
                        <td><?= e($code['discount_type']) ?></td>
                        <td class="fw-700">
                            <?= $code['discount_type'] === 'Flat' ? formatCurrency($code['value']) : $code['value'] . '%' ?>
                        </td>
                        <td class="fs-sm">
                            <?= $code['tournament_title'] ? e($code['tournament_title']) : '<span class="text-muted">All Tournaments</span>' ?>
                        </td>
                        <td>
                            <span class="fw-600"><?= $code['used_count'] ?></span>
                            <span class="text-muted">/ <?= $code['max_usage'] ?></span>
                        </td>
                        <td class="fs-sm <?= $code['expiry_date'] < date('Y-m-d') ? 'text-danger' : '' ?>">
                            <?= formatDate($code['expiry_date']) ?>
                        </td>
                        <td>
                            <?php if ($code['is_active'] && $code['expiry_date'] >= date('Y-m-d')): ?>
                                <span class="status-badge status-approved">Active</span>
                            <?php elseif (!$code['is_active']): ?>
                                <span class="status-badge status-cancelled">Disabled</span>
                            <?php else: ?>
                                <span class="status-badge status-rejected">Expired</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="<?= base_url('admin/discounts/toggle/' . $code['id']) ?>">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token'] ?? '') ?>">
                                <button type="submit" class="btn btn-sm <?= $code['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                                    <?= $code['is_active'] ? '<i class="fas fa-toggle-off"></i> Disable' : '<i class="fas fa-toggle-on"></i> Enable' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
