<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card bg-chess-1">
            <div class="stat-icon">📋</div>
            <div>
                <div class="stat-value"><?= count($registrations) ?></div>
                <div class="stat-label">Total Registrations</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card bg-chess-4">
            <div class="stat-icon">✅</div>
            <div>
                <div class="stat-value"><?= $confirmedCount ?></div>
                <div class="stat-label">Confirmed</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card bg-chess-5">
            <div class="stat-icon">⏳</div>
            <div>
                <div class="stat-value"><?= $pendingCount ?></div>
                <div class="stat-label">Pending Payment</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chess-knight me-2 text-gold"></i>My Recent Registrations</span>
                <a href="<?= base_url('user/tournaments/my') ?>" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($registrations)): ?>
                    <div class="empty-state py-4">
                        <div class="empty-icon">♟</div>
                        <p>You haven't registered for any tournaments yet</p>
                        <a href="<?= base_url('user/tournaments') ?>" class="btn-chess">Browse Tournaments</a>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($registrations, 0, 5) as $reg): ?>
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                        <div>
                            <div class="fw-600"><?= e($reg['tournament_title']) ?></div>
                            <div class="text-muted fs-xs">
                                <?= formatDate($reg['start_date']) ?> →
                                <?= formatDate($reg['end_date']) ?>
                                · <?= e($reg['tournament_type']) ?>
                            </div>
                        </div>
                        <div class="text-end">
                            <?php $ps = $reg['payment_status'] ?? 'N/A'; ?>
                            <span class="status-badge status-<?= strtolower($ps === 'N/A' ? 'pending' : $ps) ?>"><?= $ps ?></span>
                            <div class="fw-700 mt-1"><?= formatCurrency($reg['final_fee']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-user me-2 text-gold"></i>My Profile</div>
            <div class="card-body">
                <div class="mb-2">
                    <div class="text-muted fs-xs">Name</div>
                    <div class="fw-600"><?= e($currentUser['name']) ?></div>
                </div>
                <div class="mb-2">
                    <div class="text-muted fs-xs">Email</div>
                    <div class="fs-sm"><?= e($currentUser['email']) ?></div>
                </div>
                <a href="<?= base_url('user/profile') ?>" class="btn-chess w-100 justify-content-center mt-2">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fas fa-bolt me-2 text-gold"></i>Quick Actions</div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="<?= base_url('user/tournaments') ?>" class="btn-chess">
                    <i class="fas fa-chess"></i> Browse Tournaments
                </a>
                <a href="<?= base_url('user/tournaments/my') ?>" class="btn-chess-outline">
                    <i class="fas fa-list"></i> My Registrations
                </a>
            </div>
        </div>
    </div>
</div>
