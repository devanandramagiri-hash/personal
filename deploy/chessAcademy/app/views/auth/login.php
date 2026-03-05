<form method="POST" action="<?= base_url('auth/login') ?>">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <div class="mb-3">
        <label class="form-label fw-600"><i class="fas fa-envelope me-1"></i>Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com"
               value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
    </div>

    <div class="mb-4">
        <label class="form-label fw-600"><i class="fas fa-lock me-1"></i>Password</label>
        <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('password')">
                <i class="fas fa-eye" id="password-icon"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn-chess w-100 justify-content-center mb-3">
        <i class="fas fa-sign-in-alt"></i> Sign In
    </button>

    <div class="text-center">
        <a href="<?= base_url('auth/forgot-password') ?>" class="text-secondary fs-sm">Forgot password?</a>
    </div>

    <hr class="my-3">

    <p class="text-center text-secondary fs-sm mb-0">
        Don't have an account?
        <a href="<?= base_url('auth/register') ?>" class="text-gold fw-600">Create one →</a>
    </p>
</form>

<script>
function togglePwd(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');
    el.type = el.type === 'password' ? 'text' : 'password';
    icon.className = el.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
