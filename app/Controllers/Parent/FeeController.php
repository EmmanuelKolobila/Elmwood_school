<?php
/**
 * Parent Fee Controller
 * View fee notices, payment history, receipts, and balances for children
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Parent;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\ParentModel;
use App\Models\StudentFeeRecord;
use App\Models\FeePayment;
use App\Models\AcademicYear;

class FeeController
{
    /**
     * Helper to retrieve active child context for authenticated parent
     */
    private function getActiveChildContext(): ?array
    {
        $user = Auth::user();
        $parent = ParentModel::findByUserId((int)$user['id']);

        if (!$parent || empty($parent['children'])) {
            return null;
        }

        $activeChildId = isset($_GET['child_id']) ? (int)$_GET['child_id'] : (int)Session::get('parent_active_child_id', 0);
        $activeChild = null;

        foreach ($parent['children'] as $c) {
            if ((int)$c['id'] === $activeChildId) {
                $activeChild = $c;
                break;
            }
        }

        if (!$activeChild) {
            $activeChild = $parent['children'][0];
            Session::set('parent_active_child_id', $activeChild['id']);
        }

        return [
            'user'        => $user,
            'parent'      => $parent,
            'children'    => $parent['children'],
            'activeChild' => $activeChild,
        ];
    }

    /**
     * Parent Fee Statements & Invoices View
     */
    public function index(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $summary = StudentFeeRecord::getStudentBalanceSummary($studentId);
        $feeRecords = StudentFeeRecord::forStudent($studentId);
        $payments = FeePayment::forStudent($studentId);

        $currentTerm = null;
        try {
            $currentTerm = AcademicYear::getCurrentTerm();
        } catch (\Throwable $e) {}

        View::render('parent.fees.index', [
            'title'       => 'Fee Statement & Payments | ' . $ctx['activeChild']['first_name'],
            'user'        => $ctx['user'],
            'parent'      => $ctx['parent'],
            'activeChild' => $ctx['activeChild'],
            'summary'     => $summary,
            'feeRecords'  => $feeRecords,
            'payments'    => $payments,
            'currentTerm' => $currentTerm,
        ], 'parent');
    }

    /**
     * Parent View / Print Payment Receipt
     */
    public function receipt(string $id): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $payment = FeePayment::find((int)$id);
        if (!$payment) {
            Session::setFlash('danger', 'Receipt not found.');
            Router::redirect(View::url('/parent/fees'));
            return;
        }

        // Security check: Verify student belongs to this parent
        $validChildIds = array_column($ctx['children'], 'id');
        if (!in_array((int)$payment['student_id'], $validChildIds, true)) {
            Session::setFlash('danger', 'Unauthorized access to receipt record.');
            Router::redirect(View::url('/parent/fees'));
            return;
        }

        View::render('parent.fees.receipt', [
            'title'       => 'Official Payment Receipt ' . $payment['receipt_number'],
            'user'        => $ctx['user'],
            'parent'      => $ctx['parent'],
            'activeChild' => $ctx['activeChild'],
            'payment'     => $payment,
        ], 'parent');
    }
}
