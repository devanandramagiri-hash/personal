<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-users me-2"></i>User Management</div>
        <div class="page-subtitle"><?= number_format($total) ?> total users</div>
    </div>
    <a href="<?= base_url('admin/users?export=1') ?>" class="btn-chess">
        <i class="fas fa-download"></i> Export CSV
    </a>
</div>

<!-- Search -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search by name, email or phone..."
                   value="<?= e($search) ?>">
            <button type="submit" class="btn-chess btn-sm">Search</button>
            <?php if ($search): ?>
                <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary btn-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
            <div class="empty-state py-5">
                <div class="empty-icon">👥</div>
                <p>No users found<?= $search ? ' for "' . e($search) . '"' : '' ?></p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table-chess w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>Skill</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="text-muted">#<?= $u['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="fw-600"><?= e($u['name']) ?></div>
                            </div>
                            <div class="text-muted fs-xs"><?= e($u['email']) ?></div>
                        </td>
                        <td class="fs-sm"><?= e($u['phone']) ?></td>
                        <td><?= $u['age'] ?></td>
                        <td><span class="badge bg-secondary"><?= e($u['skill_level']) ?></span></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge" style="background:var(--chess-gold);color:var(--chess-dark);">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">User</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u['is_active']): ?>
                                <span class="status-badge status-approved">Active</span>
                            <?php else: ?>
                                <span class="status-badge status-cancelled">Suspended</span>
                            <?php endif; ?>
                        </td>
                        <td class="fs-xs"><?= formatDate($u['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= paginateLinks($total, RECORDS_PER_PAGE, $currentPage, base_url('admin/users?search=' . urlencode($search) . '&page={page}')) ?>

        <?php endif; ?>
    </div>
</div>
