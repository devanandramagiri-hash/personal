<div class="no-print d-flex justify-content-between align-items-center mb-3">
    <div class="page-title"><i class="fas fa-receipt me-2"></i>Payment Receipt</div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn-chess">
            <i class="fas fa-print"></i> Print Receipt
        </button>
        <a href="<?= base_url('user/tournaments/my') ?>" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
</div>

<div class="receipt-card">
    <div class="receipt-header">
        <div class="receipt-logo">♟</div>
        <h2 style="color:var(--chess-dark);margin-bottom:0.25rem;">Chess Academy</h2>
        <p style="color:var(--text-secondary);font-size:0.85rem;margin:0;">Tournament Registration Receipt</p>

        <div class="mt-3">
            <?php if ($payment['status'] === 'Approved'): ?>
                <span class="status-badge status-approved" style="font-size:0.9rem;padding:0.4em 1em;">
                    ✓ Payment Approved
                </span>
            <?php elseif ($payment['status'] === 'Rejected'): ?>
                <span class="status-badge status-rejected" style="font-size:0.9rem;padding:0.4em 1em;">
                    ✗ Payment Rejected
                </span>
            <?php else: ?>
                <span class="status-badge status-pending" style="font-size:0.9rem;padding:0.4em 1em;">
                    ⏳ Payment Pending
                </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6">
            <div class="text-muted fs-xs mb-1">Receipt No</div>
            <div class="fw-700">#<?= str_pad($payment['id'], 6, '0', STR_PAD_LEFT) ?></div>
        </div>
        <div class="col-6 text-end">
            <div class="text-muted fs-xs mb-1">Date</div>
            <div class="fw-600"><?= formatDate($payment['created_at']) ?></div>
        </div>
    </div>

    <div style="background:#f8f9fa;border-radius:8px;padding:1rem;margin-bottom:1rem;">
        <div class="fw-600 mb-2 text-uppercase" style="font-size:0.7rem;letter-spacing:1px;color:var(--text-secondary);">
            Participant Details
        </div>
        <div class="receipt-row"><span>Name</span><span class="fw-600"><?= e($payment['user_name']) ?></span></div>
        <div class="receipt-row"><span>Email</span><span><?= e($payment['user_email']) ?></span></div>
        <div class="receipt-row"><span>Phone</span><span><?= e($payment['user_phone']) ?></span></div>
    </div>

    <div style="background:#f8f9fa;border-radius:8px;padding:1rem;margin-bottom:1rem;">
        <div class="fw-600 mb-2 text-uppercase" style="font-size:0.7rem;letter-spacing:1px;color:var(--text-secondary);">
            Tournament Details
        </div>
        <div class="receipt-row"><span>Tournament</span><span class="fw-600"><?= e($payment['tournament_title']) ?></span></div>
        <div class="receipt-row"><span>Start Date</span><span><?= formatDate($payment['start_date']) ?></span></div>
        <div class="receipt-row"><span>End Date</span><span><?= formatDate($payment['end_date']) ?></span></div>
    </div>

    <div style="background:#f8f9fa;border-radius:8px;padding:1rem;margin-bottom:1rem;">
        <div class="fw-600 mb-2 text-uppercase" style="font-size:0.7rem;letter-spacing:1px;color:var(--text-secondary);">
            Payment Details
        </div>
        <?php if ($payment['upi_ref']): ?>
        <div class="receipt-row"><span>UPI Reference</span><span class="fw-600 font-monospace"><?= e($payment['upi_ref']) ?></span></div>
        <?php endif; ?>
        <div class="receipt-row receipt-total">
            <span>Amount Paid</span>
            <span class="fw-700" style="font-size:1.25rem;color:var(--chess-dark);"><?= formatCurrency($payment['amount']) ?></span>
        </div>
    </div>

    <?php if ($payment['admin_note']): ?>
    <div class="alert alert-<?= $payment['status'] === 'Approved' ? 'success' : 'danger' ?> fs-sm">
        <strong>Admin Note:</strong> <?= e($payment['admin_note']) ?>
    </div>
    <?php endif; ?>

    <?php if ($payment['reviewed_by_name']): ?>
    <div class="text-center text-muted fs-xs mt-3">
        Verified by <?= e($payment['reviewed_by_name']) ?> on <?= formatDateTime($payment['reviewed_at']) ?>
    </div>
    <?php endif; ?>

    <div class="text-center mt-4 pt-3 border-top">
        <p style="font-size:0.75rem;color:var(--text-muted);">
            This is a computer-generated receipt. For queries, contact admin@chessacademy.com
        </p>
        <div style="font-size:1.5rem;opacity:0.3;">♛ ♟ ♛</div>
    </div>
</div>
