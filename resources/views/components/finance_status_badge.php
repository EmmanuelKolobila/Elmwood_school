<?php
use App\Helpers\View;

$s = (string)($status ?? '');
$map = [
    'Fully Paid'                 => 'bg-success-subtle text-success border border-success-subtle',
    'Paid'                       => 'bg-success-subtle text-success border border-success-subtle',
    'Successful'                 => 'bg-success-subtle text-success border border-success-subtle',
    'Verified'                   => 'bg-success-subtle text-success border border-success-subtle',
    'Approved'                   => 'bg-success-subtle text-success border border-success-subtle',
    'Matched'                    => 'bg-success-subtle text-success border border-success-subtle',
    'Active'                     => 'bg-success-subtle text-success border border-success-subtle',
    'Partially Paid'             => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    'Pending'                    => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    'Pending Verification'       => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    'More Information Requested' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
    'Draft'                      => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
    'Not Paid'                   => 'bg-danger-subtle text-danger border border-danger-subtle',
    'Unpaid'                     => 'bg-danger-subtle text-danger border border-danger-subtle',
    'Overdue'                    => 'bg-danger text-white',
    'Failed'                     => 'bg-danger-subtle text-danger border border-danger-subtle',
    'Rejected'                   => 'bg-danger-subtle text-danger border border-danger-subtle',
    'Discrepancy'                => 'bg-danger-subtle text-danger border border-danger-subtle',
    'Unmatched'                  => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
    'Refunded'                   => 'bg-dark-subtle text-dark border border-dark-subtle',
    'Partially Refunded'         => 'bg-info-subtle text-info-emphasis border border-info-subtle',
    'Inactive'                   => 'bg-light text-muted border',
    'Archived'                   => 'bg-light text-muted border',
    'No Fees Assigned'           => 'bg-light text-muted border',
];
$cls = $map[$s] ?? 'bg-light text-dark border';
?>
<span class="badge <?= $cls ?> rounded-pill px-2 py-1" style="font-size: 0.75rem;"><?= View::e($s) ?></span>
