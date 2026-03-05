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
<div class="auth-wrapper chess-board-bg">
    <div class="auth-card">
        <div class="auth-logo">
            <span class="chess-icon">♟</span>
            <h1>Chess Academy</h1>
            <p>Your journey to mastery starts here</p>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-danger flash-alert" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?= $errorMsg ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success flash-alert" role="alert">
                <i class="fas fa-check-circle"></i> <?= $successMsg ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</div>

<!-- Dark mode toggle (floating) -->
<button class="theme-toggle" id="themeToggle" title="Toggle dark mode"
        style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;"></button>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
