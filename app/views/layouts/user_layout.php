<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Chess Academy') ?> – Chess Academy</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>♟</text></svg>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar user-navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('user/dashboard') ?>">
            <span style="font-size:1.5rem;">♟</span> Chess Academy
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#userNav">
            <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
        </button>
        <div class="collapse navbar-collapse" id="userNav">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'user/dashboard') ? 'active' : '' ?>"
                       href="<?= base_url('user/dashboard') ?>">
                        <i class="fas fa-home me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'user/tournaments') ? 'active' : '' ?>"
                       href="<?= base_url('user/tournaments') ?>">
                        <i class="fas fa-chess-knight me-1"></i>Tournaments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'tournaments/my') ? 'active' : '' ?>"
                       href="<?= base_url('user/tournaments/my') ?>">
                        <i class="fas fa-list me-1"></i>My Registrations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'user/profile') ? 'active' : '' ?>"
                       href="<?= base_url('user/profile') ?>">
                        <i class="fas fa-user me-1"></i><?= e($currentUser['name'] ?? 'Profile') ?>
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center ms-2">
                    <button class="theme-toggle" id="themeToggle" title="Toggle dark mode"></button>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('auth/logout') ?>">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Content -->
<main class="user-content">
    <div class="container">
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success alert-dismissible fade show flash-alert mt-3" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= e($successMsg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger alert-dismissible fade show flash-alert mt-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= $errorMsg ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</main>

<!-- Footer -->
<footer style="background:var(--chess-dark);color:rgba(255,255,255,0.6);text-align:center;padding:1.25rem;font-size:0.8rem;margin-top:2rem;">
    <span style="font-size:1.2rem;">♟</span>
    Chess Academy &copy; <?= date('Y') ?> &nbsp;|&nbsp; All rights reserved
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
