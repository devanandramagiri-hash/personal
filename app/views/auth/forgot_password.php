<p class="text-secondary text-center fs-sm mb-4">
    Enter your registered email address and we'll send you a password reset link.
</p>

<form method="POST" action="<?= base_url('auth/forgot-password') ?>">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <div class="mb-4">
        <label class="form-label fw-600"><i class="fas fa-envelope me-1"></i>Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" required autofocus>
    </div>

    <button type="submit" class="btn-chess w-100 justify-content-center mb-3">
        <i class="fas fa-paper-plane"></i> Send Reset Link
    </button>

    <p class="text-center text-secondary fs-sm mb-0">
        <a href="<?= base_url('auth/login') ?>" class="text-gold fw-600">← Back to Login</a>
    </p>
</form>
