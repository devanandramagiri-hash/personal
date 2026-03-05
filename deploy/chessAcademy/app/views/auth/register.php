<form method="POST" action="<?= base_url('auth/register') ?>">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-600"><i class="fas fa-user me-1"></i>Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="John Smith"
                   value="<?= e($_POST['name'] ?? '') ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-600"><i class="fas fa-envelope me-1"></i>Email</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com"
                   value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-600"><i class="fas fa-phone me-1"></i>Phone</label>
            <input type="tel" name="phone" class="form-control" placeholder="9876543210"
                   value="<?= e($_POST['phone'] ?? '') ?>" pattern="[6-9][0-9]{9}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-600"><i class="fas fa-birthday-cake me-1"></i>Age</label>
            <input type="number" name="age" class="form-control" placeholder="25" min="5" max="100"
                   value="<?= e($_POST['age'] ?? '') ?>" required>
        </div>

        <div class="col-md-8">
            <label class="form-label fw-600"><i class="fas fa-chess me-1"></i>Skill Level</label>
            <select name="skill_level" class="form-select" required>
                <option value="">Select your level</option>
                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
                    <option value="<?= $level ?>" <?= ($_POST['skill_level'] ?? '') === $level ? 'selected' : '' ?>>
                        <?= $level ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-600"><i class="fas fa-lock me-1"></i>Password</label>
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Min 8 characters" minlength="8" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('password')">
                    <i class="fas fa-eye" id="password-icon"></i>
                </button>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-600"><i class="fas fa-lock me-1"></i>Confirm Password</label>
            <div class="input-group">
                <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                       placeholder="Repeat password" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('confirm_password')">
                    <i class="fas fa-eye" id="confirm_password-icon"></i>
                </button>
            </div>
        </div>
    </div>

    <button type="submit" class="btn-chess w-100 justify-content-center mt-4 mb-3">
        <i class="fas fa-user-plus"></i> Create Account
    </button>

    <p class="text-center text-secondary fs-sm mb-0">
        Already have an account?
        <a href="<?= base_url('auth/login') ?>" class="text-gold fw-600">Sign in →</a>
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
