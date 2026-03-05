<?php
$cardMeta = [
    'users'         => ['icon' => '👥', 'label' => 'Total Users',           'color' => 'bg-chess-1'],
    'tournaments'   => ['icon' => '♟',  'label' => 'Tournaments',           'color' => 'bg-chess-2'],
    'registrations' => ['icon' => '📋', 'label' => 'Total Registrations',   'color' => 'bg-chess-3'],
    'revenue'       => ['icon' => '💰', 'label' => 'Revenue',               'color' => 'bg-chess-4'],
    'pending'       => ['icon' => '⏳', 'label' => 'Pending Payments',      'color' => 'bg-chess-5'],
    'discounts'     => ['icon' => '🎟', 'label' => 'Discount Codes',        'color' => 'bg-chess-6'],
];
$meta = $cardMeta[$card] ?? ['icon' => '📊', 'label' => 'Report', 'color' => 'bg-chess-1'];
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <div class="page-title"><?= $meta['icon'] ?> <?= e($title) ?></div>
        <div class="page-subtitle">
            <a href="<?= base_url('admin/dashboard') ?>" class="text-secondary text-decoration-none">
                ← Back to Dashboard
            </a>
        </div>
    </div>
    <div class="text-secondary fs-sm"><?= date('l, d M Y') ?></div>
</div>

<!-- ══════════════════════════════════════════════════════
     CARD: USERS
     ══════════════════════════════════════════════════════ -->
<?php if ($card === 'users'): ?>

<!-- Summary Row -->
<div class="row g-3 mb-4">
    <?php
    $pills = [
        ['Total',        $summary['total'],        'bg-chess-1'],
        ['Active',       $summary['active'],        'bg-chess-2'],
        ['Inactive',     $summary['inactive'],      'bg-chess-5'],
        ['Beginners',    $summary['beginners'],     'bg-chess-3'],
        ['Intermediate', $summary['intermediate'],  'bg-chess-4'],
        ['Advanced',     $summary['advanced'],      'bg-chess-6'],
    ];
    foreach ($pills as [$label, $value, $cls]): ?>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card <?= $cls ?> py-3">
            <div><div class="stat-value"><?= number_format($value) ?></div><div class="stat-label"><?= $label ?></div></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Skill Level Breakdown -->
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-pie me-2 text-gold"></i>Breakdown by Skill Level</div>
            <div class="card-body">
                <canvas id="skillChart" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-layer-group me-2 text-gold"></i>Skill Level Details</div>
            <div class="card-body p-0">
                <table class="table-chess w-100">
                    <thead><tr><th>Skill Level</th><th>Total</th><th>Active</th><th>Avg Age</th></tr></thead>
                    <tbody>
                        <?php foreach ($bySkill as $row): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= e($row['skill_level'] ?: 'Unknown') ?></span></td>
                            <td><?= number_format($row['total']) ?></td>
                            <td><?= number_format($row['active']) ?></td>
                            <td><?= $row['avg_age'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-clock me-2 text-gold"></i>Last 20 Registered Users</span>
        <a href="<?= base_url('admin/users') ?>" class="btn btn-sm btn-chess">View All Users →</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Age</th><th>Skill</th><th>Registrations</th><th>Status</th><th>Joined</th></tr></thead>
                <tbody>
                    <?php foreach ($recentUsers as $u): ?>
                    <tr>
                        <td class="text-secondary"><?= $u['id'] ?></td>
                        <td class="fw-600"><?= e($u['name']) ?></td>
                        <td class="text-secondary"><?= e($u['email']) ?></td>
                        <td><?= $u['age'] ?></td>
                        <td><span class="badge bg-secondary"><?= e($u['skill_level']) ?></span></td>
                        <td><?= $u['reg_count'] ?></td>
                        <td>
                            <?php if ($u['is_active']): ?>
                                <span class="status-badge status-confirmed">Active</span>
                            <?php else: ?>
                                <span class="status-badge status-cancelled">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-secondary"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('skillChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($bySkill, 'skill_level')) ?>,
        datasets: [{ data: <?= json_encode(array_column($bySkill, 'total')) ?>,
            backgroundColor: ['#667eea','#f5576c','#43e97b','#fa709a'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>


<!-- ══════════════════════════════════════════════════════
     CARD: TOURNAMENTS
     ══════════════════════════════════════════════════════ -->
<?php elseif ($card === 'tournaments'): ?>

<div class="row g-3 mb-4">
    <?php
    $pills = [
        ['Total',    $summary['total'],   'bg-chess-1'],
        ['Active',   $summary['active'],  'bg-chess-2'],
        ['Inactive', $summary['inactive'],'bg-chess-5'],
        ['Online',   $summary['online'],  'bg-chess-3'],
        ['Offline',  $summary['offline'], 'bg-chess-4'],
    ];
    foreach ($pills as [$label, $value, $cls]): ?>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card <?= $cls ?> py-3">
            <div><div class="stat-value"><?= $value ?></div><div class="stat-label"><?= $label ?></div></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-chess-king me-2 text-gold"></i>All Tournaments with Registration Stats</span>
        <a href="<?= base_url('admin/tournaments/create') ?>" class="btn btn-sm btn-chess">+ New Tournament</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr>
                        <th>Tournament</th><th>Type</th><th>Entry Fee</th>
                        <th>Max</th><th>Confirmed</th><th>Pending</th><th>Cancelled</th>
                        <th>Fill %</th><th>Revenue</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tournaments as $t):
                        $fillPct = $t['max_participants'] > 0
                            ? round(($t['confirmed'] / $t['max_participants']) * 100)
                            : 0;
                    ?>
                    <tr>
                        <td class="fw-600"><?= e($t['title']) ?></td>
                        <td><span class="badge bg-secondary"><?= e($t['tournament_type']) ?></span></td>
                        <td>₹<?= number_format($t['entry_fee'], 0) ?></td>
                        <td><?= $t['max_participants'] ?></td>
                        <td class="text-success fw-600"><?= $t['confirmed'] ?></td>
                        <td class="text-warning"><?= $t['pending'] ?></td>
                        <td class="text-danger"><?= $t['cancelled'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;min-width:60px">
                                    <div class="progress-bar bg-success" style="width:<?= $fillPct ?>%"></div>
                                </div>
                                <span class="text-secondary fs-sm"><?= $fillPct ?>%</span>
                            </div>
                        </td>
                        <td class="text-gold fw-600">₹<?= number_format($t['revenue'], 0) ?></td>
                        <td>
                            <?php if ($t['is_active']): ?>
                                <span class="status-badge status-confirmed">Active</span>
                            <?php else: ?>
                                <span class="status-badge status-cancelled">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= base_url('admin/tournaments/participants/' . $t['id']) ?>"
                               class="btn btn-sm btn-outline-primary" title="View Participants">
                                <i class="fas fa-users"></i>
                            </a>
                            <a href="<?= base_url('admin/tournaments/edit/' . $t['id']) ?>"
                               class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- ══════════════════════════════════════════════════════
     CARD: REGISTRATIONS
     ══════════════════════════════════════════════════════ -->
<?php elseif ($card === 'registrations'): ?>

<div class="row g-3 mb-4">
    <?php
    $pills = [
        ['Total',     $summary['total'],     'bg-chess-1'],
        ['Confirmed', $summary['confirmed'], 'bg-chess-2'],
        ['Pending',   $summary['pending'],   'bg-chess-5'],
        ['Cancelled', $summary['cancelled'], 'bg-chess-3'],
    ];
    foreach ($pills as [$label, $value, $cls]): ?>
    <div class="col-6 col-md-3">
        <div class="stat-card <?= $cls ?> py-3">
            <div><div class="stat-value"><?= number_format($value) ?></div><div class="stat-label"><?= $label ?></div></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-pie me-2 text-gold"></i>Status Breakdown</div>
            <div class="card-body"><canvas id="regStatusChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chess-board me-2 text-gold"></i>Per-Tournament Breakdown</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table-chess w-100">
                        <thead><tr><th>Tournament</th><th>Fee</th><th>Total</th><th>Confirmed</th><th>Pending</th><th>Cancelled</th><th>Fill</th></tr></thead>
                        <tbody>
                            <?php foreach ($byTournament as $t): ?>
                            <tr>
                                <td class="fw-600">
                                    <a href="<?= base_url('admin/tournaments/participants/' . $t['id']) ?>"
                                       class="text-decoration-none"><?= e($t['title']) ?></a>
                                </td>
                                <td>₹<?= number_format($t['entry_fee'], 0) ?></td>
                                <td><?= $t['total_regs'] ?></td>
                                <td class="text-success fw-600"><?= $t['confirmed'] ?></td>
                                <td class="text-warning"><?= $t['pending'] ?></td>
                                <td class="text-danger"><?= $t['cancelled'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <div class="progress flex-grow-1" style="height:5px;min-width:50px">
                                            <div class="progress-bar bg-success" style="width:<?= $t['fill_pct'] ?>%"></div>
                                        </div>
                                        <span class="text-secondary fs-sm"><?= $t['fill_pct'] ?>%</span>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-clock me-2 text-gold"></i>Last 20 Registrations</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead><tr><th>#</th><th>User</th><th>Skill</th><th>Tournament</th><th>Original Fee</th><th>Discount</th><th>Final Fee</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    <?php foreach ($recent as $r): ?>
                    <tr>
                        <td class="text-secondary"><?= $r['id'] ?></td>
                        <td>
                            <div class="fw-600"><?= e($r['user_name']) ?></div>
                            <div class="text-secondary fs-sm"><?= e($r['email']) ?></div>
                        </td>
                        <td><span class="badge bg-secondary"><?= e($r['skill_level']) ?></span></td>
                        <td><?= e($r['tournament_title']) ?></td>
                        <td>₹<?= number_format($r['entry_fee'], 0) ?></td>
                        <td class="text-success">
                            <?= $r['discount_amount'] > 0 ? '−₹' . number_format($r['discount_amount'], 0) : '—' ?>
                        </td>
                        <td class="fw-600">₹<?= number_format($r['final_fee'], 0) ?></td>
                        <td>
                            <?php
                            $statusClass = match($r['status']) {
                                'Confirmed' => 'status-confirmed',
                                'Pending'   => 'status-pending',
                                default     => 'status-cancelled',
                            };
                            ?>
                            <span class="status-badge <?= $statusClass ?>"><?= e($r['status']) ?></span>
                        </td>
                        <td class="text-secondary"><?= date('d M Y, H:i', strtotime($r['registered_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('regStatusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Confirmed', 'Pending', 'Cancelled'],
        datasets: [{ data: [<?= $summary['confirmed'] ?>, <?= $summary['pending'] ?>, <?= $summary['cancelled'] ?>],
            backgroundColor: ['#43e97b','#f5a623','#f5576c'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>


<!-- ══════════════════════════════════════════════════════
     CARD: REVENUE
     ══════════════════════════════════════════════════════ -->
<?php elseif ($card === 'revenue'): ?>

<div class="row g-3 mb-4">
    <?php
    $pills = [
        ['Approved Revenue',  '₹' . number_format($summary['approved'], 2),  'bg-chess-2'],
        ['Approved Payments', number_format($summary['approved_count']),       'bg-chess-1'],
        ['Pending Revenue',   '₹' . number_format($summary['pending'], 2),   'bg-chess-5'],
        ['Pending Payments',  number_format($summary['pending_count']),        'bg-chess-4'],
        ['Rejected Revenue',  '₹' . number_format($summary['rejected'], 2),  'bg-chess-3'],
        ['Rejected Payments', number_format($summary['rejected_count']),       'bg-chess-6'],
    ];
    foreach ($pills as [$label, $value, $cls]): ?>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card <?= $cls ?> py-3">
            <div><div class="stat-value" style="font-size:1.1rem"><?= $value ?></div><div class="stat-label"><?= $label ?></div></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chess-king me-2 text-gold"></i>Revenue by Tournament</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table-chess w-100">
                        <thead><tr><th>Tournament</th><th>Type</th><th>Fee</th><th>Payments</th><th>Approved</th><th>Pending</th><th>Discount Given</th></tr></thead>
                        <tbody>
                            <?php foreach ($byTournament as $t): ?>
                            <tr>
                                <td class="fw-600"><?= e($t['title']) ?></td>
                                <td><span class="badge bg-secondary"><?= e($t['tournament_type']) ?></span></td>
                                <td>₹<?= number_format($t['entry_fee'], 0) ?></td>
                                <td><?= $t['payment_count'] ?></td>
                                <td class="text-success fw-600">₹<?= number_format($t['revenue'], 0) ?></td>
                                <td class="text-warning">₹<?= number_format($t['pending'], 0) ?></td>
                                <td class="text-danger">−₹<?= number_format($t['discount_given'], 0) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-700">
                                <td colspan="4">Total</td>
                                <td class="text-success">₹<?= number_format(array_sum(array_column($byTournament, 'revenue')), 0) ?></td>
                                <td class="text-warning">₹<?= number_format(array_sum(array_column($byTournament, 'pending')), 0) ?></td>
                                <td class="text-danger">−₹<?= number_format(array_sum(array_column($byTournament, 'discount_given')), 0) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-chart-pie me-2 text-gold"></i>Revenue Distribution</div>
            <div class="card-body"><canvas id="revenueChart" height="240"></canvas></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-calendar-alt me-2 text-gold"></i>Monthly Revenue (Last 12 Months)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead><tr><th>Month</th><th>Payments Collected</th><th>Revenue (Approved)</th></tr></thead>
                <tbody>
                    <?php foreach ($monthly as $m): ?>
                    <tr>
                        <td class="fw-600"><?= e($m['month']) ?></td>
                        <td><?= $m['payments'] ?></td>
                        <td class="text-gold fw-600">₹<?= number_format($m['revenue'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const revByT = <?= json_encode($byTournament) ?>;
new Chart(document.getElementById('revenueChart'), {
    type: 'doughnut',
    data: {
        labels: revByT.map(t => t.title.substring(0, 22)),
        datasets: [{ data: revByT.map(t => parseFloat(t.revenue)),
            backgroundColor: ['#667eea','#f5576c','#4facfe','#43e97b','#fa709a','#30cfd0','#e2b96f','#a78bfa','#f59e0b','#10b981'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
});
</script>


<!-- ══════════════════════════════════════════════════════
     CARD: PENDING PAYMENTS
     ══════════════════════════════════════════════════════ -->
<?php elseif ($card === 'pending'): ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card bg-chess-5 py-3">
            <div class="stat-icon">⏳</div>
            <div>
                <div class="stat-value"><?= number_format($summary['count']) ?></div>
                <div class="stat-label">Payments Awaiting Review</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card bg-chess-4 py-3">
            <div class="stat-icon">💸</div>
            <div>
                <div class="stat-value">₹<?= number_format($summary['total_amount'], 2) ?></div>
                <div class="stat-label">Total Pending Amount</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 d-flex align-items-center">
        <a href="<?= base_url('admin/payments?status=Pending') ?>" class="btn-chess w-100 text-center py-3">
            <i class="fas fa-money-check-alt me-2"></i> Open Full Payments Panel →
        </a>
    </div>
</div>

<?php if (empty($payments)): ?>
<div class="card">
    <div class="card-body">
        <div class="empty-state py-5">
            <div class="empty-icon">✅</div>
            <p class="fw-600">No pending payments — all caught up!</p>
        </div>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-header"><i class="fas fa-hourglass-half me-2 text-gold"></i>Pending Payments — Oldest First</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr><th>#</th><th>User</th><th>Tournament</th><th>UPI Ref</th><th>Original</th><th>Discount</th><th>Amount</th><th>Submitted</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                    <tr>
                        <td class="text-secondary"><?= $p['id'] ?></td>
                        <td>
                            <div class="fw-600"><?= e($p['user_name']) ?></div>
                            <div class="text-secondary fs-sm"><?= e($p['email']) ?></div>
                            <div class="text-secondary fs-sm"><?= e($p['phone']) ?></div>
                        </td>
                        <td>
                            <div><?= e($p['tournament_title']) ?></div>
                            <span class="badge bg-secondary"><?= e($p['tournament_type']) ?></span>
                        </td>
                        <td class="text-secondary fs-sm"><?= e($p['upi_ref']) ?></td>
                        <td>₹<?= number_format($p['original_fee'], 0) ?></td>
                        <td class="text-success"><?= $p['discount_amount'] > 0 ? '−₹' . number_format($p['discount_amount'], 0) : '—' ?></td>
                        <td class="fw-700 text-gold">₹<?= number_format($p['amount'], 0) ?></td>
                        <td class="text-secondary fs-sm"><?= date('d M Y\nH:i', strtotime($p['created_at'])) ?></td>
                        <td>
                            <?php if ($p['screenshot_path']): ?>
                            <a href="<?= base_url('public/uploads/payments/' . $p['screenshot_path']) ?>"
                               target="_blank" class="btn btn-sm btn-outline-info mb-1" title="View Screenshot">
                                <i class="fas fa-image"></i>
                            </a>
                            <?php endif; ?>
                            <form method="POST" action="<?= base_url('admin/payments/approve/' . $p['id']) ?>" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                <input type="hidden" name="admin_note" value="Approved via dashboard drilldown">
                                <button type="submit" class="btn btn-sm btn-success mb-1" title="Approve"
                                        onclick="return confirm('Approve this payment?')">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                            <form method="POST" action="<?= base_url('admin/payments/reject/' . $p['id']) ?>" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                <input type="hidden" name="admin_note" value="Rejected via dashboard drilldown">
                                <button type="submit" class="btn btn-sm btn-danger mb-1" title="Reject"
                                        onclick="return confirm('Reject this payment?')">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>


<!-- ══════════════════════════════════════════════════════
     CARD: DISCOUNTS
     ══════════════════════════════════════════════════════ -->
<?php elseif ($card === 'discounts'): ?>

<div class="row g-3 mb-4">
    <?php
    $pills = [
        ['Total Codes',  $summary['total'],   'bg-chess-1'],
        ['Active Codes', $summary['active'],  'bg-chess-2'],
        ['Inactive',     $summary['inactive'],'bg-chess-5'],
    ];
    foreach ($pills as [$label, $value, $cls]): ?>
    <div class="col-md-4">
        <div class="stat-card <?= $cls ?> py-3">
            <div><div class="stat-value"><?= $value ?></div><div class="stat-label"><?= $label ?></div></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-tags me-2 text-gold"></i>All Discount Codes with Usage</span>
        <a href="<?= base_url('admin/discounts/create') ?>" class="btn btn-sm btn-chess">+ New Code</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr><th>Code</th><th>Type</th><th>Value</th><th>Tournament</th><th>Used / Max</th><th>Usage %</th><th>Discount Given</th><th>Fees Collected</th><th>Expiry</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($codes as $dc):
                        $usagePct = $dc['max_usage'] > 0 ? round($dc['times_used'] / $dc['max_usage'] * 100) : 0;
                        $isExpired = $dc['expiry_date'] && strtotime($dc['expiry_date']) < time();
                    ?>
                    <tr>
                        <td class="fw-700"><?= e($dc['code']) ?></td>
                        <td><span class="badge bg-secondary"><?= e($dc['discount_type']) ?></span></td>
                        <td class="fw-600 text-gold">
                            <?= $dc['discount_type'] === 'Flat'
                                ? '₹' . number_format($dc['value'], 0)
                                : $dc['value'] . '%' ?>
                        </td>
                        <td class="text-secondary fs-sm">
                            <?= $dc['tournament_title'] ? e($dc['tournament_title']) : '<span class="text-muted">All tournaments</span>' ?>
                        </td>
                        <td><?= $dc['times_used'] ?> / <?= $dc['max_usage'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;min-width:60px">
                                    <div class="progress-bar <?= $usagePct >= 90 ? 'bg-danger' : 'bg-success' ?>"
                                         style="width:<?= $usagePct ?>%"></div>
                                </div>
                                <span class="fs-sm text-secondary"><?= $usagePct ?>%</span>
                            </div>
                        </td>
                        <td class="text-danger">−₹<?= number_format($dc['total_discount_given'], 0) ?></td>
                        <td class="text-success fw-600">₹<?= number_format($dc['total_fees_collected'], 0) ?></td>
                        <td class="<?= $isExpired ? 'text-danger' : 'text-secondary' ?> fs-sm">
                            <?= $dc['expiry_date'] ? date('d M Y', strtotime($dc['expiry_date'])) : '—' ?>
                            <?= $isExpired ? ' <span class="badge bg-danger">Expired</span>' : '' ?>
                        </td>
                        <td>
                            <?php if ($dc['is_active'] && !$isExpired): ?>
                                <span class="status-badge status-confirmed">Active</span>
                            <?php elseif ($isExpired): ?>
                                <span class="status-badge status-cancelled">Expired</span>
                            <?php else: ?>
                                <span class="status-badge status-pending">Disabled</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-700">
                        <td colspan="6">Totals</td>
                        <td class="text-danger">−₹<?= number_format(array_sum(array_column($codes, 'total_discount_given')), 0) ?></td>
                        <td class="text-success">₹<?= number_format(array_sum(array_column($codes, 'total_fees_collected')), 0) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php endif; ?>
