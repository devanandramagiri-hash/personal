<!-- Page Header -->
<div class="page-header">
    <div>
        <div class="page-title"><span>♛</span> Dashboard</div>
        <div class="page-subtitle">Welcome back, <?= e($currentUser['name'] ?? 'Admin') ?>! Here's what's happening.</div>
    </div>
    <div class="text-secondary fs-sm"><?= date('l, d M Y') ?></div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <a href="<?= base_url('admin/drilldown?card=users') ?>" class="stat-card-link">
            <div class="stat-card bg-chess-1">
                <div class="stat-icon">👥</div>
                <div>
                    <div class="stat-value"><?= number_format($userStats['total']) ?></div>
                    <div class="stat-label">Total Users (<?= $userStats['active'] ?> active)</div>
                </div>
                <div class="stat-drill-hint">View Report →</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-4">
        <a href="<?= base_url('admin/drilldown?card=tournaments') ?>" class="stat-card-link">
            <div class="stat-card bg-chess-2">
                <div class="stat-icon">♟</div>
                <div>
                    <div class="stat-value"><?= $tournamentStats['active'] ?></div>
                    <div class="stat-label">Active Tournaments (<?= $tournamentStats['total'] ?> total)</div>
                </div>
                <div class="stat-drill-hint">View Report →</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-4">
        <a href="<?= base_url('admin/drilldown?card=registrations') ?>" class="stat-card-link">
            <div class="stat-card bg-chess-3">
                <div class="stat-icon">📋</div>
                <div>
                    <div class="stat-value"><?= number_format($tournamentStats['total_registrations']) ?></div>
                    <div class="stat-label">Total Registrations</div>
                </div>
                <div class="stat-drill-hint">View Report →</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-4">
        <a href="<?= base_url('admin/drilldown?card=revenue') ?>" class="stat-card-link">
            <div class="stat-card bg-chess-4">
                <div class="stat-icon">💰</div>
                <div>
                    <div class="stat-value"><?= formatCurrency($revenueStats['total_revenue']) ?></div>
                    <div class="stat-label">Total Revenue (Approved)</div>
                </div>
                <div class="stat-drill-hint">View Report →</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-4">
        <a href="<?= base_url('admin/drilldown?card=pending') ?>" class="stat-card-link">
            <div class="stat-card bg-chess-5">
                <div class="stat-icon">⏳</div>
                <div>
                    <div class="stat-value"><?= formatCurrency($revenueStats['pending_revenue']) ?></div>
                    <div class="stat-label">Pending Payments</div>
                </div>
                <div class="stat-drill-hint">View Report →</div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-4">
        <a href="<?= base_url('admin/drilldown?card=discounts') ?>" class="stat-card-link">
            <div class="stat-card bg-chess-6">
                <div class="stat-icon">🎟</div>
                <div>
                    <div class="stat-value"><?= $discountStats['active'] ?></div>
                    <div class="stat-label">Active Discount Codes</div>
                </div>
                <div class="stat-drill-hint">View Report →</div>
            </div>
        </a>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Monthly Revenue Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-line me-2 text-gold"></i>Monthly Revenue (Last 12 Months)</span>
                <span class="badge bg-success"><?= number_format($successRate, 1) ?>% Success Rate</span>
            </div>
            <div class="card-body chart-container">
                <canvas id="monthlyRevenueChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Revenue by Tournament -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie me-2 text-gold"></i>Revenue by Tournament
            </div>
            <div class="card-body chart-container">
                <canvas id="tournamentRevenueChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row -->
<div class="row g-3">
    <!-- Registration Trend -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-bar me-2 text-gold"></i>Registrations – Last 7 Days
            </div>
            <div class="card-body chart-container">
                <canvas id="registrationTrendChart" height="150"></canvas>
            </div>
        </div>
    </div>

    <!-- Most Popular & Quick Actions -->
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-trophy me-2 text-gold"></i>Most Popular Tournament</div>
            <div class="card-body">
                <?php if ($mostPopular): ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-700"><?= e($mostPopular['title']) ?></div>
                            <div class="text-secondary fs-sm"><?= $mostPopular['participant_count'] ?> participants</div>
                        </div>
                        <a href="<?= base_url('admin/tournaments/participants/' . $mostPopular['id']) ?>"
                           class="btn btn-sm btn-chess">View →</a>
                    </div>
                <?php else: ?>
                    <div class="empty-state"><div class="empty-icon">♟</div><p>No tournaments yet</p></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fas fa-bolt me-2 text-gold"></i>Quick Actions</div>
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="<?= base_url('admin/tournaments/create') ?>" class="btn-chess">
                    <i class="fas fa-plus"></i> New Tournament
                </a>
                <a href="<?= base_url('admin/discounts/create') ?>" class="btn-chess-outline">
                    <i class="fas fa-tag"></i> New Discount
                </a>
                <a href="<?= base_url('admin/payments') ?>" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-money-check-alt"></i> Review Payments
                </a>
                <a href="<?= base_url('admin/users?export=1') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-download"></i> Export Users
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts -->
<script>
const chartDefaults = {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
        x: { grid: { color: 'rgba(128,128,128,0.1)' } },
        y: { grid: { color: 'rgba(128,128,128,0.1)' }, beginAtZero: true }
    }
};

// Monthly Revenue
const monthlyData = <?= json_encode($monthlyRevenue) ?>;
new Chart(document.getElementById('monthlyRevenueChart'), {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.month),
        datasets: [{
            label: 'Revenue (₹)',
            data: monthlyData.map(d => d.revenue),
            borderColor: '#e2b96f',
            backgroundColor: 'rgba(226,185,111,0.15)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#e2b96f',
        }]
    },
    options: { ...chartDefaults, plugins: { legend: { display: true } } }
});

// Tournament Revenue Pie
const revData = <?= json_encode($revenueByTournament) ?>;
new Chart(document.getElementById('tournamentRevenueChart'), {
    type: 'doughnut',
    data: {
        labels: revData.map(d => d.title.substring(0, 20)),
        datasets: [{
            data: revData.map(d => d.total_revenue),
            backgroundColor: ['#667eea','#f5576c','#4facfe','#43e97b','#fa709a','#30cfd0'],
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
});

// Registration Trend
const trendData = <?= json_encode($registrationTrend) ?>;
new Chart(document.getElementById('registrationTrendChart'), {
    type: 'bar',
    data: {
        labels: trendData.map(d => d.day),
        datasets: [{
            label: 'Registrations',
            data: trendData.map(d => d.registrations),
            backgroundColor: 'rgba(226,185,111,0.7)',
            borderColor: '#e2b96f',
            borderWidth: 1,
            borderRadius: 6,
        }]
    },
    options: chartDefaults
});
</script>
