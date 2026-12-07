<?php
use App\Helpers\Money;
use App\Helpers\View;

$s = $report['summary'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= View::e($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #1e2614; background: #fff; padding: 24px; }
        .eis-header { border-bottom: 3px double #5d7936; padding-bottom: 12px; margin-bottom: 20px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <span class="text-muted small">Use browser Print &rarr; Save as PDF</span>
        <button onclick="window.print()" class="btn btn-success btn-sm">Print / Save PDF</button>
    </div>

    <div class="eis-header text-center">
        <h3 class="fw-bold mb-0" style="color: #5d7936;">ELMWOOD INTERNATIONAL SCHOOL</h3>
        <div>Comprehensive Financial Report &bull; Generated <?= date('d M Y, h:i A') ?></div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-3 border p-2"><small class="text-muted d-block">Expected</small><strong><?= Money::format($s['total_fees_expected']) ?></strong></div>
        <div class="col-3 border p-2"><small class="text-muted d-block">Collected</small><strong class="text-success"><?= Money::format($s['total_confirmed_received']) ?></strong></div>
        <div class="col-3 border p-2"><small class="text-muted d-block">Outstanding</small><strong class="text-danger"><?= Money::format($s['total_outstanding']) ?></strong></div>
        <div class="col-3 border p-2"><small class="text-muted d-block">Collection Rate</small><strong><?= number_format($s['collection_percentage'], 1) ?>%</strong></div>
    </div>

    <h6 class="fw-bold">Student Payment Status Summary</h6>
    <p class="small">
        Total Students: <strong><?= (int)$s['total_students'] ?></strong> |
        Fully Paid: <strong><?= (int)$s['fully_paid_students'] ?></strong> |
        Partially Paid: <strong><?= (int)$s['partially_paid_students'] ?></strong> |
        Not Paid: <strong><?= (int)$s['not_paid_students'] ?></strong> |
        Overdue: <strong><?= (int)$s['overdue_students'] ?></strong>
    </p>

    <h6 class="fw-bold mt-4">Student Accounts Breakdown</h6>
    <table class="table table-bordered table-sm small">
        <thead><tr><th>ID</th><th>Student</th><th>Class</th><th>Due</th><th>Paid</th><th>Balance</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($report['student_accounts'] as $sa): ?>
                <tr>
                    <td><?= View::e($sa['student_code']) ?></td>
                    <td><?= View::e($sa['first_name'] . ' ' . $sa['last_name']) ?></td>
                    <td><?= View::e($sa['class_name']) ?></td>
                    <td><?= Money::format($sa['total_due']) ?></td>
                    <td><?= Money::format($sa['total_confirmed_paid']) ?></td>
                    <td><?= Money::format($sa['outstanding_balance']) ?></td>
                    <td><?= View::e($sa['payment_status']) ?><?= !empty($sa['has_overdue']) && (float)$sa['outstanding_balance'] > 0 ? ' (Overdue)' : '' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
