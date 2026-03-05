<p class="text-secondary text-center fs-sm mb-4">Enter your new password below.</p>

<form method="POST" action="<?= base_url('auth/reset-password?token=' . e($token)) ?>">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <div class="mb-3">
        <label class="form-label fw-600"><i class="fas fa-lock me-1"></i>New Password</label>
        <div class="input-group">
            <input type="password" name="password" id="password" class="form-control"
                   placeholder="Min 8 characters" minlength="8" required autofocus>
            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('password')">
                <i class="fas fa-eye" id="password-icon"></i>
            </button>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-600"><i class="fas fa-lock me-1"></i>Confirm Password</label>
        <div class="input-group">
            <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                   placeholder="Repeat password" required>
            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('confirm_password')">
                <i class="fas fa-eye" id="confirm_password-icon"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn-chess w-100 justify-content-center">
        <i class="fas fa-key"></i> Reset Password
    </button>
</form>

<script>
function togglePwd(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');
    el.type = el.type === 'password' ? 'text' : 'password';
    icon.className = el.type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
