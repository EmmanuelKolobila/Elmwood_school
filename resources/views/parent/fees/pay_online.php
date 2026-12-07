<?php
use App\Helpers\Money;
use App\Helpers\View;

$st = $detail['student'];
?>
<div class="mb-3">
    <h3 class="h5 h4-md fw-bold mb-1" style="color: var(--eis-primary);">
        <i class="fa-solid fa-credit-card me-2"></i>Online Fee Payment (Paystack)
    </h3>
    <p class="text-muted small mb-0">Secure online fee checkout for <strong><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?></strong> &bull; Currency: <strong>GHS (GH&#8373;)</strong></p>
</div>

<?php View::component('parent_fees_nav', ['activeChild' => $activeChild]); ?>

<?php if (!$paystackEnabled): ?>
    <div class="alert alert-warning border-warning mb-3 mb-md-4 p-3">
        <h6 class="fw-bold mb-1"><i class="fa-solid fa-circle-info me-1"></i> Paystack API Keys Not Configured Yet</h6>
        <p class="small mb-2">Add your Paystack keys (<code>PAYSTACK_PUBLIC_KEY</code> and <code>PAYSTACK_SECRET_KEY</code>) in <code>.env</code> to activate live/test Paystack Checkout redirection. You can still review the payment options below or submit an offline bank transfer receipt.</p>
        <a href="<?= View::url('/parent/fees/report-payment?child_id=' . (int)$st['id']) ?>" class="btn btn-sm btn-primary-green w-100 w-sm-auto">
            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Submit Offline Bank Transfer / Receipt
        </a>
    </div>
<?php endif; ?>

<div class="row g-3 g-md-4 mb-4">
    <div class="col-lg-7">
        <div class="card-modern p-3 p-md-4">
            <?php if (empty($unpaidObligations)): ?>
                <div class="text-center py-4">
                    <i class="fa-solid fa-circle-check text-success fa-3x mb-3"></i>
                    <h5>All Assigned Fees Paid!</h5>
                    <p class="text-muted small mb-0"><?= View::e($st['first_name']) ?> has no outstanding fees for this term.</p>
                </div>
            <?php else: ?>
                <form method="POST" action="<?= View::url('/parent/fees/paystack/initiate') ?>" id="paystackForm">
                    <?= View::csrfField() ?>
                    <input type="hidden" name="student_id" value="<?= (int)$st['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">1. Select Fee to Pay *</label>
                        <select name="student_fee_obligation_id" id="payOblSelect" class="form-select" required onchange="syncPayDetails()">
                            <?php foreach ($unpaidObligations as $uo): ?>
                                <option value="<?= (int)$uo['id'] ?>"
                                        data-balance="<?= View::e($uo['balance']) ?>"
                                        data-partial="<?= (int)$uo['allow_partial_payment'] ?>"
                                        data-name="<?= View::e($uo['fee_name']) ?>"
                                        <?= $selectedObligationId === (int)$uo['id'] ? 'selected' : '' ?>>
                                    <?= View::e($uo['fee_name']) ?> &mdash; Balance: <?= Money::format($uo['balance']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">2. Payment Option *</label>
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <label class="p-3 rounded-3 border flex-fill bg-light" id="fullRadioBox" style="cursor: pointer;">
                                <input type="radio" name="pay_option" value="full" id="fullRadio" checked onchange="syncPayDetails()">
                                <strong class="ms-1">Full Outstanding Balance</strong>
                                <div class="small text-muted ms-4" id="fullBalanceHint"></div>
                            </label>
                            <label class="p-3 rounded-3 border flex-fill bg-light" id="partialRadioBox" style="cursor: pointer;">
                                <input type="radio" name="pay_option" value="partial" id="partialRadio" onchange="syncPayDetails()">
                                <strong class="ms-1">Partial Payment</strong>
                                <div class="small text-muted ms-4">Pay a custom amount</div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-3 d-none" id="partialAmountWrap">
                        <label class="form-label fw-semibold">Enter Partial Amount (GH&#8373;) *</label>
                        <input type="number" step="0.01" min="1" name="partial_amount" id="partialAmountInput" class="form-control form-control-lg fw-bold text-success" placeholder="e.g. 500.00">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">3. Preferred Paystack Payment Method</label>
                        <select name="payment_channel" class="form-select">
                            <option value="">All Enabled Paystack Channels (Card, MoMo, Bank)</option>
                            <option value="mobile_money">Mobile Money (MTN / Telecel / AT)</option>
                            <option value="card">Visa / Mastercard Debit or Credit Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <div class="p-3 rounded-3 mb-4" style="background: var(--eis-bg); border: 1px solid var(--eis-border);">
                        <h6 class="fw-bold mb-2 small text-uppercase text-muted">Payment Review</h6>
                        <div class="d-flex justify-content-between gap-2 small mb-1"><span class="text-muted flex-shrink-0">Child:</span><strong class="text-end"><?= View::e($st['first_name'] . ' ' . $st['last_name']) ?> (<?= View::e($st['student_id']) ?>)</strong></div>
                        <div class="d-flex justify-content-between gap-2 small mb-1"><span class="text-muted flex-shrink-0">Selected Fee:</span><strong id="reviewFeeName" class="text-end">-</strong></div>
                        <div class="d-flex justify-content-between align-items-center gap-2 small mb-1">
                            <span class="text-muted flex-shrink-0">Paystack Status:</span>
                            <?php if ($paystackEnabled): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><?= strtoupper(View::e($paystackMode)) ?> READY</span>
                            <?php else: ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">AWAITING API KEYS (.env)</span>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2 border-top pt-2 mt-2">
                            <span class="fw-bold">Amount to Pay:</span>
                            <strong class="fs-5 text-success text-end" id="reviewAmount">GH₵0.00</strong>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary-green btn-lg w-100 py-2 py-md-3 fw-bold fs-6" id="payNowBtn">
                            <i class="fa-solid fa-lock me-2"></i> PAY NOW WITH PAYSTACK
                        </button>
                        <a href="<?= View::url('/parent/fees/report-payment?child_id=' . (int)$st['id']) ?>" class="btn btn-outline-green btn-sm w-100 py-2">
                            <i class="fa-solid fa-cloud-arrow-up me-1"></i> Or Report Offline Bank Transfer
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-modern p-3 p-md-4 h-100">
            <h6 class="fw-bold mb-3" style="color: var(--eis-primary);"><i class="fa-solid fa-shield-halved me-2"></i>Supported Channels &amp; Security</h6>
            <p class="small text-muted">Available channels depend on those enabled on Elmwood International School's Paystack Ghana merchant account:</p>
            <ul class="small text-muted ps-3 mb-3">
                <li>Visa &amp; Mastercard Debit/Credit Cards</li>
                <li>Mobile Money (MTN MoMo, Telecel Cash, AT Money)</li>
                <li>Bank Transfer</li>
            </ul>
            <div class="p-3 rounded-3 bg-light border small text-muted">
                <i class="fa-solid fa-lock text-success me-1"></i> Your card or Mobile Money details are processed directly on Paystack's PCI-DSS certified checkout and are never stored on Elmwood servers. Every payment is independently verified on our server before updating your child's fee balance.
            </div>
        </div>
    </div>
</div>

<script>
function syncPayDetails() {
    const sel = document.getElementById('payOblSelect');
    if (!sel) return;
    const opt = sel.options[sel.selectedIndex];
    const bal = parseFloat(opt.dataset.balance || '0');
    const allowPartial = opt.dataset.partial === '1';
    const feeName = opt.dataset.name || '';

    document.getElementById('fullBalanceHint').textContent = 'GH₵' + bal.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('reviewFeeName').textContent = feeName;

    const fullBox = document.getElementById('fullRadioBox');
    const fullRadio = document.getElementById('fullRadio');
    const partialBox = document.getElementById('partialRadioBox');
    const partialRadio = document.getElementById('partialRadio');
    const partialWrap = document.getElementById('partialAmountWrap');
    const partialInput = document.getElementById('partialAmountInput');

    if (!allowPartial) {
        partialBox.classList.add('d-none');
        fullRadio.checked = true;
        partialWrap.classList.add('d-none');
    } else {
        partialBox.classList.remove('d-none');
    }

    const isPartial = partialRadio && partialRadio.checked && allowPartial;
    fullBox.style.borderColor = !isPartial ? 'var(--eis-primary)' : '';
    fullBox.style.borderWidth = !isPartial ? '2px' : '1px';
    partialBox.style.borderColor = isPartial ? 'var(--eis-primary)' : '';
    partialBox.style.borderWidth = isPartial ? '2px' : '1px';

    if (isPartial) {
        partialWrap.classList.remove('d-none');
        partialInput.max = bal;
        partialInput.required = true;
        const entered = parseFloat(partialInput.value || '0');
        document.getElementById('reviewAmount').textContent = 'GH₵' + (isNaN(entered) ? 0 : entered).toLocaleString('en-US', {minimumFractionDigits: 2});
    } else {
        partialWrap.classList.add('d-none');
        if (partialInput) partialInput.required = false;
        document.getElementById('reviewAmount').textContent = 'GH₵' + bal.toLocaleString('en-US', {minimumFractionDigits: 2});
    }
}
document.addEventListener('DOMContentLoaded', () => {
    syncPayDetails();
    const pi = document.getElementById('partialAmountInput');
    if (pi) pi.addEventListener('input', syncPayDetails);
    const form = document.getElementById('paystackForm');
    if (form) {
        form.addEventListener('submit', () => {
            const btn = document.getElementById('payNowBtn');
            if (btn) {
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Connecting to Paystack...';
            }
        });
    }
});
</script>
