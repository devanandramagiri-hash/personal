<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin') ?> – Chess Academy Admin</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>♛</text></svg>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body>
<div class="admin-wrapper">

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ===================== SIDEBAR ===================== -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">♛</span>
            <div>
                <div class="brand-text">Chess Academy</div>
                <div class="brand-sub">Administration Panel</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Overview</div>
            <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'admin/dashboard') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section-label">Tournaments</div>
            <a href="<?= base_url('admin/tournaments') ?>" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'admin/tournaments') ? 'active' : '' ?>">
                <i class="fas fa-chess-king"></i> Tournaments
            </a>

            <div class="nav-section-label">Finance</div>
            <a href="<?= base_url('admin/payments') ?>" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'admin/payments') ? 'active' : '' ?>">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
            <a href="<?= base_url('admin/discounts') ?>" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'admin/discounts') ? 'active' : '' ?>">
                <i class="fas fa-tag"></i> Discount Codes
            </a>

            <div class="nav-section-label">Members</div>
            <a href="<?= base_url('admin/users') ?>" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'admin/users') ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Users
            </a>

            <div class="nav-section-label">Account</div>
            <a href="<?= base_url('user/profile') ?>" class="nav-link">
                <i class="fas fa-user-circle"></i> Profile
            </a>
            <a href="<?= base_url('auth/logout') ?>" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>

        <div class="sidebar-footer">
            <i class="fas fa-user"></i> <?= e($currentUser['name'] ?? 'Admin') ?>
        </div>
    </nav>

    <!-- ===================== MAIN CONTENT ===================== -->
    <div class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm border-0 d-lg-none" id="sidebarToggle">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                <span class="topbar-title"><?= e($title ?? '') ?></span>
            </div>
            <div class="topbar-actions">
                <button class="theme-toggle" id="themeToggle" title="Toggle dark mode"></button>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i><?= e($currentUser['name'] ?? 'Admin') ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= base_url('user/profile') ?>"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="content-area">
            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success alert-dismissible fade show flash-alert" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= e($successMsg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($errorMsg)): ?>
                <div class="alert alert-danger alert-dismissible fade show flash-alert" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= $errorMsg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
