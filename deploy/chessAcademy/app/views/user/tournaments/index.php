<div class="page-header">
    <div class="page-title"><i class="fas fa-chess me-2"></i>Available Tournaments</div>
    <div class="page-subtitle"><?= count($tournaments) ?> open tournaments</div>
</div>

<?php if (empty($tournaments)): ?>
    <div class="empty-state">
        <div class="empty-icon">♟</div>
        <p class="fw-600">No tournaments available right now</p>
        <p class="text-muted fs-sm">Check back later for upcoming events!</p>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($tournaments as $t): ?>
    <div class="col-md-6 col-xl-4">
        <div class="card tournament-card h-100">
            <div class="card-header-chess">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="tournament-badge <?= $t['tournament_type'] === 'Online' ? 'badge-online' : 'badge-offline' ?>">
                        <?= e($t['tournament_type']) ?>
                    </span>
                    <?php if ($t['is_registered']): ?>
                        <span class="status-badge status-approved" style="font-size:0.65rem;">Registered ✓</span>
                    <?php endif; ?>
                </div>
                <div class="fw-700 mt-2 fs-5"><?= e($t['title']) ?></div>
            </div>
            <div class="card-body" style="background:var(--bg-card);">
                <p class="text-muted fs-sm mb-3"><?= truncate(e($t['description']), 120) ?></p>

                <div class="d-flex justify-content-between fs-sm mb-2">
                    <span class="text-muted">📅 Start</span>
                    <span class="fw-600"><?= formatDate($t['start_date']) ?></span>
                </div>
                <div class="d-flex justify-content-between fs-sm mb-2">
                    <span class="text-muted">📅 End</span>
                    <span class="fw-600"><?= formatDate($t['end_date']) ?></span>
                </div>
                <div class="d-flex justify-content-between fs-sm mb-2">
                    <span class="text-muted">👥 Participants</span>
                    <span class="fw-600"><?= $t['participants'] ?> / <?= $t['max_participants'] ?></span>
                </div>
                <div class="d-flex justify-content-between fs-sm mb-3">
                    <span class="text-muted">💰 Entry Fee</span>
                    <span class="fw-700 fs-5 text-gold"><?= formatCurrency($t['entry_fee']) ?></span>
                </div>

                <!-- Progress bar for participants -->
                <?php $pct = min(100, round(($t['participants'] / max(1, $t['max_participants'])) * 100)); ?>
                <div class="mb-3">
                    <div class="progress" style="height:6px;border-radius:3px;">
                        <div class="progress-bar" style="width:<?= $pct ?>%;background:var(--chess-gold);"></div>
                    </div>
                    <div class="text-muted fs-xs mt-1"><?= $pct ?>% full</div>
                </div>

                <?php if ($t['is_registered']): ?>
                    <div class="btn btn-success w-100 disabled">
                        <i class="fas fa-check me-1"></i> Registered
                    </div>
                <?php elseif ($t['participants'] >= $t['max_participants']): ?>
                    <div class="btn btn-secondary w-100 disabled">Tournament Full</div>
                <?php else: ?>
                    <a href="<?= base_url('user/tournaments/register/' . $t['id']) ?>"
                       class="btn-chess w-100 justify-content-center">
                        <i class="fas fa-chess-pawn"></i> Register Now
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
