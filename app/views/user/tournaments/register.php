<div class="page-header">
    <div>
        <div class="page-title"><i class="fas fa-chess-pawn me-2"></i>Tournament Registration</div>
        <div class="page-subtitle"><?= e($tournament['title']) ?></div>
    </div>
    <a href="<?= base_url('user/tournaments') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-4">
    <!-- Tournament Info + UPI QR -->
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-info-circle me-2 text-gold"></i>Tournament Details</div>
            <div class="card-body">
                <div class="receipt-row"><span class="text-muted">Title</span><span class="fw-600"><?= e($tournament['title']) ?></span></div>
                <div class="receipt-row"><span class="text-muted">Type</span><span><?= e($tournament['tournament_type']) ?></span></div>
                <div class="receipt-row"><span class="text-muted">Start</span><span><?= formatDate($tournament['start_date']) ?></span></div>
                <div class="receipt-row"><span class="text-muted">End</span><span><?= formatDate($tournament['end_date']) ?></span></div>
                <div class="receipt-row">
                    <span class="text-muted">Entry Fee</span>
                    <span class="fw-700 fs-5 text-gold" id="displayFee"><?= formatCurrency($tournament['entry_fee']) ?></span>
                </div>
            </div>
        </div>

        <!-- UPI Payment Box -->
        <div class="card">
            <div class="card-header"><i class="fas fa-qrcode me-2 text-gold"></i>Pay via UPI</div>
            <div class="card-body">
                <div class="upi-qr-box">
                    <div id="qrcode" class="d-flex justify-content-center"></div>
                    <div class="upi-amount" id="upiAmount"><?= formatCurrency($tournament['entry_fee']) ?></div>
                    <div class="upi-id"><?= e($tournament['upi_id']) ?></div>
                    <div class="text-muted fs-xs mt-2">Scan QR or use UPI app</div>
                </div>
                <a href="<?= e($upiString) ?>" class="btn btn-outline-success w-100 mt-3" id="upiIntentBtn">
                    <i class="fas fa-mobile-alt me-1"></i> Pay via UPI App
                </a>
            </div>
        </div>
    </div>

    <!-- Registration Form -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-clipboard-check me-2 text-gold"></i>Complete Registration</div>
            <div class="card-body">
                <form method="POST" action="<?= base_url('user/tournaments/register/' . $tournament['id']) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                    <!-- Discount Code -->
                    <div class="mb-3">
                        <label class="form-label fw-600"><i class="fas fa-tag me-1"></i>Discount Code (optional)</label>
                        <div class="input-group">
                            <input type="text" name="discount_code" id="discountCode" class="form-control"
                                   placeholder="Enter discount code" maxlength="20" style="text-transform:uppercase">
                            <button type="button" class="btn btn-outline-secondary" id="applyDiscount">Apply</button>
                        </div>
                        <div id="discountMsg" class="form-text"></div>
                    </div>

                    <!-- Fee Summary -->
                    <div class="card mb-3" style="background:var(--bg-primary);">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex justify-content-between fs-sm py-1">
                                <span>Original Fee</span>
                                <span id="origFee"><?= formatCurrency($tournament['entry_fee']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between fs-sm py-1" id="discountRow" style="display:none!important;">
                                <span class="text-success">Discount</span>
                                <span class="text-success" id="discountAmt">-₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between fw-700 py-1 border-top mt-1">
                                <span>Total Payable</span>
                                <span class="text-gold" id="finalFee"><?= formatCurrency($tournament['entry_fee']) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Instructions -->
                    <div class="alert alert-info fs-sm">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Steps:</strong>
                        <ol class="mb-0 mt-1 ps-3">
                            <li>Scan the QR code or tap "Pay via UPI App"</li>
                            <li>Complete payment in your UPI app</li>
                            <li>Click "Register" below to submit your registration</li>
                            <li>Upload your payment screenshot in "My Registrations"</li>
                            <li>Admin will verify and confirm your registration</li>
                        </ol>
                    </div>

                    <button type="submit" class="btn-chess w-100 justify-content-center">
                        <i class="fas fa-check-circle"></i> Register for Tournament
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Generate QR code
const upiString = '<?= addslashes($upiString) ?>';
const tournamentId = <?= $tournament['id'] ?>;
const originalFee = <?= $tournament['entry_fee'] ?>;
let currentFee = originalFee;

function generateQR(upiStr) {
    const qrDiv = document.getElementById('qrcode');
    qrDiv.innerHTML = '';
    if (typeof QRCode !== 'undefined') {
        new QRCode(qrDiv, { text: upiStr, width: 180, height: 180, correctLevel: QRCode.CorrectLevel.M });
    }
}

generateQR(upiString);

// Discount application
document.getElementById('applyDiscount').addEventListener('click', function() {
    const code = document.getElementById('discountCode').value.trim();
    const msgEl = document.getElementById('discountMsg');

    if (!code) { msgEl.textContent = 'Please enter a discount code.'; msgEl.className = 'form-text text-danger'; return; }

    fetch('<?= base_url('api/validate-discount') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            code: code,
            tournament_id: tournamentId,
            user_id: '<?= $currentUser['id'] ?>'
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.valid) {
            msgEl.textContent = '✓ ' + data.message;
            msgEl.className = 'form-text text-success';

            const discAmt = parseFloat(data.discount_amount) || 0;
            currentFee = parseFloat(data.final_fee) || originalFee;

            document.getElementById('discountRow').style.display = 'flex';
            document.getElementById('discountAmt').textContent = '-₹' + discAmt.toFixed(2);
            document.getElementById('finalFee').textContent = '₹' + currentFee.toFixed(2);
            document.getElementById('upiAmount').textContent = '₹' + currentFee.toFixed(2);
            document.getElementById('displayFee').textContent = '₹' + currentFee.toFixed(2);

            // Regenerate QR with new amount
            const newUpi = upiString.replace(/am=[0-9.]+/, 'am=' + currentFee.toFixed(2));
            generateQR(newUpi);
            document.getElementById('upiIntentBtn').href = newUpi;
        } else {
            msgEl.textContent = '✗ ' + data.message;
            msgEl.className = 'form-text text-danger';
        }
    })
    .catch(() => {
        msgEl.textContent = 'Error validating code. Please try again.';
        msgEl.className = 'form-text text-danger';
    });
});

// Uppercase discount code input
document.getElementById('discountCode').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
</script>
