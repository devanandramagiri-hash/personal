<div class="page-header">
    <div class="page-title"><i class="fas fa-user-circle me-2"></i>My Profile</div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4">
                <div class="mb-3" style="font-size:5rem;line-height:1;">
                    <?php if (!empty($user['avatar'])): ?>
                        <img src="<?= upload_url($user['avatar']) ?>" alt="Avatar"
                             style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid var(--chess-gold);">
                    <?php else: ?>
                        <span>👤</span>
                    <?php endif; ?>
                </div>
                <div class="fw-700 fs-5"><?= e($user['name']) ?></div>
                <div class="text-muted fs-sm"><?= e($user['email']) ?></div>
                <div class="mt-2">
                    <span class="badge" style="background:var(--chess-gold);color:var(--chess-dark);">
                        <?= e($user['skill_level']) ?>
                    </span>
                </div>
                <div class="text-muted fs-xs mt-2">Member since <?= formatDate($user['created_at']) ?></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-edit me-2"></i>Edit Profile</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('user/profile/update') ?>" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-600">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= e($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Phone</label>
                            <input type="tel" name="phone" class="form-control"
                                   value="<?= e($user['phone']) ?>" pattern="[6-9][0-9]{9}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-600">Age</label>
                            <input type="number" name="age" class="form-control" min="5" max="100"
                                   value="<?= e($user['age']) ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-600">Skill Level</label>
                            <select name="skill_level" class="form-select">
                                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?>
                                    <option value="<?= $level ?>" <?= $user['skill_level'] === $level ? 'selected' : '' ?>>
                                        <?= $level ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600">Profile Picture</label>
                            <input type="file" name="avatar" class="form-control" accept="image/jpeg,image/png">
                            <div class="form-text">JPG/PNG, max 5MB</div>
                        </div>
                        <div class="col-12 border-top pt-3 mt-1">
                            <div class="text-muted fs-sm mb-2">Account Information (read-only)</div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label fs-sm text-muted">Email</label>
                                    <input type="email" class="form-control form-control-sm" value="<?= e($user['email']) ?>" disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-chess mt-4">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
