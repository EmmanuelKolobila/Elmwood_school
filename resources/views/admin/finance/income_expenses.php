<?php
use App\Helpers\Money;
use App\Helpers\View;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color: var(--eis-primary);">
            <i class="fa-solid fa-scale-balanced me-2"></i>School Income &amp; Expenses
        </h3>
        <p class="text-muted small mb-0">Confirmed school income and audited operating expenses (kept strictly separate from student fee balances)</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary-green btn-sm" data-bs-toggle="modal" data-bs-target="#addIncomeModal">
            <i class="fa-solid fa-plus me-1"></i> Record Other Income
        </button>
        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="fa-solid fa-minus me-1"></i> Record Expense
        </button>
    </div>
</div>

<!-- Summary Strip -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-modern p-3">
            <small class="text-muted fw-semibold d-block">Total Confirmed Income</small>
            <h4 class="fw-bold text-success mb-0"><?= Money::format($totalIncome) ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-3">
            <small class="text-muted fw-semibold d-block">Total School Expenses</small>
            <h4 class="fw-bold text-danger mb-0"><?= Money::format($totalExpense) ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-modern p-3" style="background: var(--eis-accent-subtle);">
            <small class="text-muted fw-semibold d-block">Net Cash Position</small>
            <h4 class="fw-bold mb-0" style="color: var(--eis-primary);"><?= Money::format($netBalance) ?></h4>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Income Table -->
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white">
                <h6 class="fw-bold mb-0 text-success">Confirmed School Income (<?= count($income) ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Ref &amp; Title</th>
                            <th>Source / Category</th>
                            <th>Date</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($income)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No income records yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($income as $inc): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= View::e($inc['title']) ?></div>
                                        <small class="text-muted font-monospace"><?= View::e($inc['income_ref']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge-brand small"><?= View::e($inc['source_type']) ?></span>
                                        <small class="d-block text-muted"><?= View::e($inc['category']) ?></small>
                                    </td>
                                    <td><small><?= View::formatDate($inc['income_date']) ?></small></td>
                                    <td class="text-end fw-bold text-success"><?= Money::format($inc['amount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Expenses Table -->
    <div class="col-lg-6">
        <div class="card-modern overflow-hidden h-100">
            <div class="p-3 px-4 border-bottom bg-white">
                <h6 class="fw-bold mb-0 text-danger">School Expenses (<?= count($expenses) ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Ref &amp; Expense</th>
                            <th>Vendor / Category</th>
                            <th>Date</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Doc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($expenses)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No expense records yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($expenses as $exp): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= View::e($exp['title']) ?></div>
                                        <small class="text-muted font-monospace"><?= View::e($exp['expense_ref']) ?></small>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold"><?= View::e($exp['vendor_or_recipient']) ?></div>
                                        <small class="text-muted"><?= View::e($exp['category']) ?></small>
                                    </td>
                                    <td><small><?= View::formatDate($exp['expense_date']) ?></small></td>
                                    <td class="text-end fw-bold text-danger"><?= Money::format($exp['amount']) ?></td>
                                    <td class="text-end">
                                        <?php if (!empty($exp['supporting_doc_path'])): ?>
                                            <a href="<?= View::url('/admin/finance/expense/doc/' . (int)$exp['id']) ?>" target="_blank" class="btn btn-sm btn-light border"><i class="fa-solid fa-paperclip"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Income Modal -->
<div class="modal fade" id="addIncomeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/income/store') ?>">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" style="color: var(--eis-primary);">Record Other Approved Income</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" required></div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-select">
                                <?php foreach ($incomeCategories as $ic): ?><option value="<?= View::e($ic) ?>"><?= View::e($ic) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6"><label class="form-label">Amount (GH&#8373;) *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label">Date *</label><input type="date" name="income_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
                        <div class="col-6"><label class="form-label">Method</label><input type="text" name="payment_method" class="form-control" value="Bank Transfer"></div>
                    </div>
                    <div class="mb-2"><label class="form-label">Reference &amp; Notes</label><input type="text" name="notes" class="form-control"></div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-green">Save Income</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= View::url('/admin/finance/expense/store') ?>" enctype="multipart/form-data">
                <?= View::csrfField() ?>
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-danger">Record School Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3"><label class="form-label">Expense Title *</label><input type="text" name="title" class="form-control" required></div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-select">
                                <?php foreach ($expenseCategories as $ec): ?><option value="<?= View::e($ec) ?>"><?= View::e($ec) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6"><label class="form-label">Amount (GH&#8373;) *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label">Vendor / Recipient *</label><input type="text" name="vendor_or_recipient" class="form-control" required></div>
                        <div class="col-6"><label class="form-label">Expense Date *</label><input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label">Payment Method</label><input type="text" name="payment_method" class="form-control" value="Bank Transfer"></div>
                        <div class="col-6"><label class="form-label">Reference No.</label><input type="text" name="reference_number" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                    <div class="mb-2"><label class="form-label">Supporting Receipt (PDF/JPG/PNG)</label><input type="file" name="supporting_doc" class="form-control" accept=".pdf,.jpg,.jpeg,.png"></div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>
