<?php
/**
 * Admin Finance & Accounts Controller
 * Complete School Fees and Accounts Management System (Sections 4.1 - 4.12 + Audit Logs)
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\Department;
use App\Models\FeeDefinition;
use App\Models\FeeInstalment;
use App\Models\FinanceAccount;
use App\Models\FinanceNotice;
use App\Models\FinanceReport;
use App\Models\FinancialAuditLog;
use App\Models\IncomeExpense;
use App\Models\OfflinePaymentSubmission;
use App\Models\PaymentReconciliation;
use App\Models\PaymentTransaction;
use App\Models\RefundAdjustment;
use App\Models\SchoolClass;
use App\Models\Student;

class FinanceController
{
    private function getFilterContext(): array
    {
        $years = AcademicYear::all();
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();

        $yearId = !empty($_GET['academic_year_id'])
            ? (int)$_GET['academic_year_id']
            : ($currentYear ? (int)$currentYear['id'] : 1);

        $terms = AcademicYear::getTerms($yearId);
        $termId = !empty($_GET['term_id'])
            ? (int)$_GET['term_id']
            : ($currentTerm && (int)$currentTerm['academic_year_id'] === $yearId
                ? (int)$currentTerm['id']
                : (!empty($terms) ? (int)$terms[0]['id'] : 1));

        return [
            'years'       => $years,
            'terms'       => $terms,
            'currentYear' => $currentYear,
            'currentTerm' => $currentTerm,
            'yearId'      => $yearId,
            'termId'      => $termId,
            'departments' => Department::all(),
            'classes'     => SchoolClass::all(),
        ];
    }

    /**
     * 4.1 Financial Overview Dashboard
     */
    public function dashboard(): void
    {
        $ctx = $this->getFilterContext();
        $deptId = !empty($_GET['department_id']) ? (int)$_GET['department_id'] : null;
        $classId = !empty($_GET['class_id']) ? (int)$_GET['class_id'] : null;

        $stats = FinanceAccount::getDashboardStatistics([
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
            'department_id'    => $deptId,
            'class_id'         => $classId,
        ]);

        View::render('admin.finance.dashboard', array_merge($ctx, [
            'title'   => 'Finance & Accounts Overview | Elmwood Admin',
            'stats'   => $stats,
            'deptId'  => $deptId,
            'classId' => $classId,
        ]), 'admin');
    }

    /**
     * 4.2 Academic Fees Management
     */
    public function academicFees(): void
    {
        $ctx = $this->getFilterContext();
        $fees = FeeDefinition::all([
            'fee_scope'        => 'Academic',
            'academic_year_id' => !empty($_GET['show_all']) ? null : $ctx['yearId'],
            'term_id'          => !empty($_GET['show_all']) ? null : $ctx['termId'],
            'status'           => $_GET['status'] ?? null,
            'search'           => $_GET['search'] ?? null,
        ]);
        $students = Student::all(['status' => 'Active']);

        View::render('admin.finance.fees_list', array_merge($ctx, [
            'title'       => 'Academic Fees Management | Elmwood Admin',
            'feeScope'    => 'Academic',
            'categories'  => FeeDefinition::ACADEMIC_CATEGORIES,
            'fees'        => $fees,
            'students'    => $students,
            'statusFilter'=> $_GET['status'] ?? '',
            'search'      => $_GET['search'] ?? '',
        ]), 'admin');
    }

    /**
     * 4.3 Additional Fees Management
     */
    public function additionalFees(): void
    {
        $ctx = $this->getFilterContext();
        $fees = FeeDefinition::all([
            'fee_scope'        => 'Additional',
            'academic_year_id' => !empty($_GET['show_all']) ? null : $ctx['yearId'],
            'term_id'          => !empty($_GET['show_all']) ? null : $ctx['termId'],
            'status'           => $_GET['status'] ?? null,
            'search'           => $_GET['search'] ?? null,
        ]);
        $students = Student::all(['status' => 'Active']);

        View::render('admin.finance.fees_list', array_merge($ctx, [
            'title'       => 'Additional Fees Management | Elmwood Admin',
            'feeScope'    => 'Additional',
            'categories'  => FeeDefinition::ADDITIONAL_CATEGORIES,
            'fees'        => $fees,
            'students'    => $students,
            'statusFilter'=> $_GET['status'] ?? '',
            'search'      => $_GET['search'] ?? '',
        ]), 'admin');
    }

    public function storeFee(): void
    {
        $user = Auth::user();
        $scope = ($_POST['fee_scope'] ?? 'Academic') === 'Additional' ? 'Additional' : 'Academic';
        $backUrl = $scope === 'Additional' ? '/admin/finance/additional-fees' : '/admin/finance/academic-fees';

        $v = Validator::make($_POST, [
            'fee_name'         => 'required',
            'fee_category'     => 'required',
            'academic_year_id' => 'required|numeric',
            'term_id'          => 'required|numeric',
            'amount'           => 'required|numeric',
            'payment_due_date' => 'required',
        ]);

        if ($v->fails()) {
            Session::setFlash('danger', $v->firstError());
            Router::redirect(View::url($backUrl));
            return;
        }

        try {
            FeeDefinition::create($_POST, (int)$user['id']);
            Session::setFlash('success', "{$scope} fee saved successfully.");
        } catch (\Throwable $e) {
            Session::setFlash('danger', 'Unable to save fee: ' . $e->getMessage());
        }
        Router::redirect(View::url($backUrl));
    }

    public function updateFee(string $id): void
    {
        $user = Auth::user();
        $fee = FeeDefinition::find((int)$id);
        $backUrl = ($fee && $fee['fee_scope'] === 'Additional') ? '/admin/finance/additional-fees' : '/admin/finance/academic-fees';

        try {
            FeeDefinition::update((int)$id, $_POST, (int)$user['id']);
            Session::setFlash('success', 'Fee definition updated successfully.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url($backUrl));
    }

    public function changeFeeStatus(string $id): void
    {
        $user = Auth::user();
        $fee = FeeDefinition::find((int)$id);
        $backUrl = ($fee && $fee['fee_scope'] === 'Additional') ? '/admin/finance/additional-fees' : '/admin/finance/academic-fees';

        $newStatus = $_POST['status'] ?? '';
        $notify = !empty($_POST['notify_parents']);
        $selectedStudents = array_map('intval', $_POST['selected_student_ids'] ?? []);

        try {
            if ($newStatus === 'Active') {
                $assigned = FeeDefinition::activateAndAssign((int)$id, (int)$user['id'], $selectedStudents, $notify);
                Session::setFlash('success', "Fee activated. {$assigned} new student obligation(s) created and account statuses recalculated.");
            } else {
                FeeDefinition::changeStatus((int)$id, $newStatus, (int)$user['id']);
                Session::setFlash('success', "Fee status updated to {$newStatus}.");
            }
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url($backUrl));
    }

    public function feeStudents(string $id): void
    {
        $fee = FeeDefinition::find((int)$id);
        if (!$fee) {
            Session::setFlash('danger', 'Fee definition not found.');
            Router::redirect(View::url('/admin/finance/academic-fees'));
            return;
        }

        $assigned = FeeDefinition::getAssignedStudents((int)$id);
        $allStudents = Student::all(['status' => 'Active']);
        $assignedIds = array_column($assigned, 'student_id');
        $unassigned = array_values(array_filter($allStudents, fn($s) => !in_array((int)$s['id'], $assignedIds, true)));

        View::render('admin.finance.fee_students', [
            'title'      => 'Assigned Students: ' . $fee['fee_name'],
            'fee'        => $fee,
            'assigned'   => $assigned,
            'unassigned' => $unassigned,
        ], 'admin');
    }

    public function assignAdditionalStudents(string $id): void
    {
        $user = Auth::user();
        $studentIds = array_map('intval', $_POST['student_ids'] ?? []);
        $notify = !empty($_POST['notify_parents']);
        try {
            $count = FeeDefinition::activateAndAssign((int)$id, (int)$user['id'], $studentIds, $notify);
            Session::setFlash('success', "{$count} student(s) assigned to this fee and statuses recalculated.");
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/fees/' . (int)$id . '/students'));
    }

    /**
     * 4.4 Student Fee Accounts
     */
    public function studentAccounts(): void
    {
        $ctx = $this->getFilterContext();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'academic_year_id' => $ctx['yearId'],
            'term_id'          => $ctx['termId'],
            'department_id'    => $_GET['department_id'] ?? '',
            'class_id'         => $_GET['class_id'] ?? '',
            'payment_status'   => $_GET['payment_status'] ?? '',
            'search'           => $_GET['search'] ?? '',
        ];

        $result = FinanceAccount::getStudentAccounts($filters, $page, 20);

        View::render('admin.finance.student_accounts', array_merge($ctx, [
            'title'   => 'Student Fee Accounts | Elmwood Admin',
            'result'  => $result,
            'filters' => $filters,
        ]), 'admin');
    }

    public function studentAccountDetail(string $studentId): void
    {
        $ctx = $this->getFilterContext();
        $detail = FinanceAccount::getStudentAccountDetail((int)$studentId, $ctx['yearId'], $ctx['termId']);
        if (!$detail) {
            Session::setFlash('danger', 'Student account not found.');
            Router::redirect(View::url('/admin/finance/accounts'));
            return;
        }

        View::render('admin.finance.student_account_detail', array_merge($ctx, [
            'title'   => 'Fee Account: ' . $detail['student']['first_name'] . ' ' . $detail['student']['last_name'],
            'detail'  => $detail,
            'isPrint' => !empty($_GET['print']),
        ]), 'admin');
    }

    public function downloadStatement(string $studentId): void
    {
        $ctx = $this->getFilterContext();
        $detail = FinanceAccount::getStudentAccountDetail((int)$studentId, $ctx['yearId'], $ctx['termId']);
        if (!$detail) {
            Session::setFlash('danger', 'Student account not found.');
            Router::redirect(View::url('/admin/finance/accounts'));
            return;
        }

        $s = $detail['student'];
        $filename = 'Statement_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $s['student_id']) . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF";
        echo "<html><head><meta charset='UTF-8'></head><body>";
        echo "<h3>ELMWOOD INTERNATIONAL SCHOOL - STUDENT FEE STATEMENT</h3>";
        echo "<p>Student: " . View::e($s['first_name'] . ' ' . $s['last_name']) . " (" . View::e($s['student_id']) . ") | Class: " . View::e($s['class_name']) . "</p>";
        echo "<p>Total Due: " . Money::format($detail['summary']['total_due'] ?? 0) . " | Confirmed Paid: " . Money::format($detail['summary']['total_confirmed_paid'] ?? 0) . " | Outstanding: " . Money::format($detail['summary']['outstanding_balance'] ?? 0) . "</p>";
        echo "<table border='1'><tr><th>Code</th><th>Fee Name</th><th>Scope</th><th>Category</th><th>Assigned</th><th>Paid</th><th>Adjustments</th><th>Balance</th><th>Deadline</th><th>Status</th></tr>";
        foreach ($detail['obligations'] as $o) {
            echo "<tr><td>{$o['fee_code']}</td><td>" . View::e($o['fee_name']) . "</td><td>{$o['fee_scope']}</td><td>" . View::e($o['fee_category']) . "</td><td>{$o['assigned_amount']}</td><td>{$o['paid_amount']}</td><td>{$o['adjustment_amount']}</td><td>{$o['balance']}</td><td>{$o['deadline']}</td><td>{$o['status']}</td></tr>";
        }
        echo "</table></body></html>";
        exit;
    }

    /**
     * 4.5 Payments & Transactions Management
     */
    public function transactions(): void
    {
        $ctx = $this->getFilterContext();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'search'            => $_GET['search'] ?? '',
            'student_id'        => $_GET['student_id'] ?? '',
            'fee_definition_id' => $_GET['fee_definition_id'] ?? '',
            'payment_method'    => $_GET['payment_method'] ?? '',
            'payment_status'    => $_GET['payment_status'] ?? '',
            'date_from'         => $_GET['date_from'] ?? '',
            'date_to'           => $_GET['date_to'] ?? '',
        ];

        $result = PaymentTransaction::listTransactions($filters, $page, 25);
        $students = Student::all();
        $fees = FeeDefinition::all();

        View::render('admin.finance.transactions', array_merge($ctx, [
            'title'    => 'Payments & Transactions | Elmwood Admin',
            'result'   => $result,
            'filters'  => $filters,
            'students' => $students,
            'fees'     => $fees,
        ]), 'admin');
    }

    public function recordPaymentForm(): void
    {
        $studentId = (int)($_GET['student_id'] ?? 0);
        $selectedStudent = $studentId > 0 ? Student::find($studentId) : null;
        $obligations = [];
        if ($selectedStudent) {
            $obligations = Database::fetchAll("
                SELECT sfo.*, fd.fee_name, fd.fee_code, fd.fee_scope, y.name as year_name, t.name as term_name
                FROM student_fee_obligations sfo
                JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
                JOIN academic_years y ON y.id = sfo.academic_year_id
                JOIN academic_terms t ON t.id = sfo.term_id
                WHERE sfo.student_id = ? AND sfo.balance > 0.00 AND sfo.is_active = 1 AND fd.status = 'Active'
                ORDER BY sfo.due_date ASC
            ", [$studentId]);
        }

        View::render('admin.finance.record_payment', [
            'title'           => 'Record Offline Payment | Elmwood Admin',
            'students'        => Student::all(['status' => 'Active']),
            'selectedStudent' => $selectedStudent,
            'studentId'       => $studentId,
            'obligations'     => $obligations,
        ], 'admin');
    }

    public function saveManualPayment(): void
    {
        $user = Auth::user();
        $v = Validator::make($_POST, [
            'student_fee_obligation_id' => 'required|numeric',
            'amount'                    => 'required|numeric',
            'payment_date'              => 'required',
            'payment_method'            => 'required',
            'transaction_ref'           => 'required',
        ]);

        if ($v->fails()) {
            Session::setFlash('danger', $v->firstError());
            Router::redirect(View::url('/admin/finance/record-payment?student_id=' . ($_POST['student_id'] ?? 0)));
            return;
        }

        try {
            $txId = PaymentTransaction::recordVerifiedPayment([
                'transaction_ref'           => trim($_POST['transaction_ref']),
                'student_fee_obligation_id' => (int)$_POST['student_fee_obligation_id'],
                'amount'                    => $_POST['amount'],
                'payment_date'              => $_POST['payment_date'],
                'payment_method'            => $_POST['payment_method'],
                'payment_channel'           => $_POST['payment_channel'] ?? $_POST['payment_method'],
                'gateway_reference'         => trim($_POST['gateway_reference'] ?? $_POST['transaction_ref']),
                'notes'                     => trim($_POST['notes'] ?? ''),
            ], (int)$user['id']);

            Session::setFlash('success', 'Payment verified, allocated, and official receipt generated.');
            Router::redirect(View::url('/admin/finance/receipt/' . $txId));
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
            Router::redirect(View::url('/admin/finance/record-payment?student_id=' . ($_POST['student_id'] ?? 0)));
        }
    }

    public function receipt(string $id): void
    {
        $tx = PaymentTransaction::findDetailed((int)$id);
        if (!$tx) {
            Session::setFlash('danger', 'Transaction receipt not found.');
            Router::redirect(View::url('/admin/finance/transactions'));
            return;
        }

        View::render('admin.finance.receipt', [
            'title' => 'Official Receipt ' . ($tx['receipt_number'] ?: $tx['transaction_ref']),
            'tx'    => $tx,
        ], 'admin');
    }

    public function exportTransactions(): void
    {
        $user = Auth::user();
        $filters = [
            'search'            => $_GET['search'] ?? '',
            'student_id'        => $_GET['student_id'] ?? '',
            'fee_definition_id' => $_GET['fee_definition_id'] ?? '',
            'payment_method'    => $_GET['payment_method'] ?? '',
            'payment_status'    => $_GET['payment_status'] ?? '',
            'date_from'         => $_GET['date_from'] ?? '',
            'date_to'           => $_GET['date_to'] ?? '',
        ];
        $result = PaymentTransaction::listTransactions($filters, 1, 5000);

        FinancialAuditLog::record((int)$user['id'], Auth::primaryRole(), 'transactions_exported', 'export', null, null, null, ['count' => count($result['rows']), 'filters' => $filters]);

        $filename = 'Elmwood_Transactions_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Transaction Ref', 'Receipt No', 'Student ID', 'Student Name', 'Class', 'Fee Name', 'Amount (GHS)', 'Payment Method', 'Channel', 'Payment Date', 'Payment Status', 'Verification Status']);
        foreach ($result['rows'] as $r) {
            fputcsv($out, [
                $r['transaction_ref'],
                $r['receipt_number'] ?? '',
                $r['student_code'],
                $r['student_first'] . ' ' . $r['student_last'],
                $r['class_name'],
                $r['fee_name'] ?? '',
                $r['amount'],
                $r['payment_method'],
                $r['payment_channel'] ?? '',
                $r['payment_date'],
                $r['payment_status'],
                $r['verification_status'],
            ]);
        }
        fclose($out);
        exit;
    }

    /**
     * 4.6 Manual Payment Verification
     */
    public function verification(): void
    {
        $statusFilter = $_GET['status'] ?? 'All';
        $submissions = OfflinePaymentSubmission::listAll($statusFilter);

        View::render('admin.finance.verification', [
            'title'        => 'Manual Payment Verification | Elmwood Admin',
            'submissions'  => $submissions,
            'statusFilter' => $statusFilter,
        ], 'admin');
    }

    public function approveSubmission(string $id): void
    {
        $user = Auth::user();
        try {
            $txId = OfflinePaymentSubmission::approve((int)$id, (int)$user['id'], trim($_POST['admin_notes'] ?? ''));
            Session::setFlash('success', 'Offline payment approved, balance updated, parent notified, and official receipt generated.');
            Router::redirect(View::url('/admin/finance/receipt/' . $txId));
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
            Router::redirect(View::url('/admin/finance/verification'));
        }
    }

    public function rejectSubmission(string $id): void
    {
        $user = Auth::user();
        try {
            OfflinePaymentSubmission::reject((int)$id, (int)$user['id'], trim($_POST['rejection_reason'] ?? ''));
            Session::setFlash('warning', 'Payment submission rejected and parent notified with reason.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/verification'));
    }

    public function requestSubmissionInfo(string $id): void
    {
        $user = Auth::user();
        try {
            OfflinePaymentSubmission::requestMoreInfo((int)$id, (int)$user['id'], trim($_POST['admin_notes'] ?? ''));
            Session::setFlash('info', 'Request for additional information sent to parent.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/verification'));
    }

    public function viewPrivateReceipt(string $id): void
    {
        $sub = OfflinePaymentSubmission::find((int)$id);
        if (!$sub || empty($sub['receipt_file_path'])) {
            http_response_code(404);
            echo 'Uploaded receipt not found.';
            return;
        }
        $this->streamPrivateFile($sub['receipt_file_path'], $sub['receipt_mime_type'], $sub['receipt_original_name']);
    }

    /**
     * 4.7 Fee Notices & Reminders
     */
    public function notices(): void
    {
        $ctx = $this->getFilterContext();
        $history = FinanceNotice::getDeliveryHistory(50);
        $fees = FeeDefinition::all(['academic_year_id' => $ctx['yearId'], 'term_id' => $ctx['termId']]);
        $students = Student::all(['status' => 'Active']);

        View::render('admin.finance.notices', array_merge($ctx, [
            'title'      => 'Fee Notices & Reminders | Elmwood Admin',
            'history'    => $history,
            'categories' => FinanceNotice::CATEGORIES,
            'fees'       => $fees,
            'students'   => $students,
        ]), 'admin');
    }

    public function sendNotice(): void
    {
        $user = Auth::user();
        $v = Validator::make($_POST, [
            'title'   => 'required',
            'message' => 'required',
        ]);
        if ($v->fails()) {
            Session::setFlash('danger', $v->firstError());
            Router::redirect(View::url('/admin/finance/notices'));
            return;
        }

        try {
            $count = FinanceNotice::sendTargetedNotice($_POST, (int)$user['id']);
            Session::setFlash('success', "Fee notice dispatched cleanly to {$count} parent recipient(s).");
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/notices'));
    }

    /**
     * 4.8 Instalment Management
     */
    public function instalments(): void
    {
        $ctx = $this->getFilterContext();
        $fees = FeeDefinition::all(['academic_year_id' => $ctx['yearId'], 'term_id' => $ctx['termId']]);
        foreach ($fees as &$f) {
            $f['instalments'] = FeeInstalment::forFee((int)$f['id']);
        }
        $statusFilter = $_GET['status'] ?? '';
        $studentInstalments = FeeInstalment::getAdminOverview($ctx['yearId'], $ctx['termId'], $statusFilter ?: null);

        View::render('admin.finance.instalments', array_merge($ctx, [
            'title'              => 'Instalment Management | Elmwood Admin',
            'fees'               => $fees,
            'studentInstalments' => $studentInstalments,
            'statusFilter'       => $statusFilter,
        ]), 'admin');
    }

    public function saveInstalments(): void
    {
        $user = Auth::user();
        $feeId = (int)($_POST['fee_definition_id'] ?? 0);
        $titles = $_POST['inst_title'] ?? [];
        $amounts = $_POST['inst_amount'] ?? [];
        $dates = $_POST['inst_due_date'] ?? [];
        $allowExceed = !empty($_POST['allow_exceed']);

        $items = [];
        for ($i = 0; $i < count($amounts); $i++) {
            $items[] = [
                'title'    => $titles[$i] ?? ('Instalment ' . ($i + 1)),
                'amount'   => $amounts[$i] ?? 0,
                'due_date' => $dates[$i] ?? '',
            ];
        }

        try {
            FeeInstalment::saveSchedule($feeId, $items, (int)$user['id'], $allowExceed);
            Session::setFlash('success', 'Instalment schedule saved and student instalment records updated.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/instalments'));
    }

    public function toggleInstalments(string $id): void
    {
        $user = Auth::user();
        $enabled = !empty($_POST['enabled']);
        FeeInstalment::toggleFeeInstalments((int)$id, $enabled, (int)$user['id']);
        Session::setFlash('success', 'Instalment setting updated.');
        Router::redirect(View::url('/admin/finance/instalments'));
    }

    /**
     * 4.9 Income & Expenses
     */
    public function incomeExpenses(): void
    {
        $filters = [
            'date_from' => $_GET['date_from'] ?? '',
            'date_to'   => $_GET['date_to'] ?? '',
        ];
        $income = IncomeExpense::listIncome($filters);
        $expenses = IncomeExpense::listExpenses($filters);

        $totalIncome = '0.00';
        foreach ($income as $i) { $totalIncome = Money::add($totalIncome, $i['amount']); }
        $totalExpense = '0.00';
        foreach ($expenses as $e) { $totalExpense = Money::add($totalExpense, $e['amount']); }

        View::render('admin.finance.income_expenses', [
            'title'             => 'Income & Expenses | Elmwood Admin',
            'income'            => $income,
            'expenses'          => $expenses,
            'totalIncome'       => $totalIncome,
            'totalExpense'      => $totalExpense,
            'netBalance'        => Money::sub($totalIncome, $totalExpense),
            'incomeCategories'  => IncomeExpense::INCOME_CATEGORIES,
            'expenseCategories' => IncomeExpense::EXPENSE_CATEGORIES,
            'filters'           => $filters,
        ], 'admin');
    }

    public function storeIncome(): void
    {
        $user = Auth::user();
        try {
            IncomeExpense::createIncome($_POST, (int)$user['id']);
            Session::setFlash('success', 'Approved income record added and audited.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/income-expenses'));
    }

    public function storeExpense(): void
    {
        $user = Auth::user();
        try {
            IncomeExpense::createExpense($_POST, $_FILES['supporting_doc'] ?? null, (int)$user['id']);
            Session::setFlash('success', 'School expense recorded and audited.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/income-expenses'));
    }

    public function updateExpense(string $id): void
    {
        $user = Auth::user();
        try {
            IncomeExpense::updateExpense((int)$id, $_POST, (int)$user['id']);
            Session::setFlash('success', 'Expense record updated and audited.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/income-expenses'));
    }

    public function viewExpenseDoc(string $id): void
    {
        $exp = IncomeExpense::findExpense((int)$id);
        if (!$exp || empty($exp['supporting_doc_path'])) {
            http_response_code(404);
            echo 'Supporting document not found.';
            return;
        }
        $this->streamPrivateFile($exp['supporting_doc_path'], $exp['supporting_doc_mime'] ?? 'application/octet-stream', $exp['supporting_doc_name'] ?? 'document');
    }

    /**
     * 4.10 Bank & Paystack Reconciliation
     */
    public function reconciliation(): void
    {
        $statusFilter = $_GET['status'] ?? 'All';
        $channelFilter = $_GET['channel'] ?? 'All';
        $records = PaymentReconciliation::listAll($statusFilter, $channelFilter);
        $counts = PaymentReconciliation::getSummaryCounts();
        $dupWarnings = PaymentReconciliation::getDuplicateWarnings();
        $failedTx = Database::fetchAll("
            SELECT pt.*, s.student_id as student_code, s.first_name, s.last_name
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            WHERE pt.payment_status IN ('Failed', 'Rejected', 'Refunded', 'Partially Refunded')
            ORDER BY pt.created_at DESC LIMIT 30
        ");

        View::render('admin.finance.reconciliation', [
            'title'         => 'Bank & Paystack Reconciliation | Elmwood Admin',
            'records'       => $records,
            'counts'        => $counts,
            'dupWarnings'   => $dupWarnings,
            'failedTx'      => $failedTx,
            'statusFilter'  => $statusFilter,
            'channelFilter' => $channelFilter,
        ], 'admin');
    }

    public function updateReconciliation(string $id): void
    {
        $user = Auth::user();
        try {
            PaymentReconciliation::updateStatus((int)$id, $_POST['reconciliation_status'] ?? 'Pending', trim($_POST['discrepancy_notes'] ?? ''), (int)$user['id']);
            Session::setFlash('success', 'Reconciliation status updated.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/reconciliation'));
    }

    public function uploadBankStatement(): void
    {
        $user = Auth::user();
        try {
            $res = PaymentReconciliation::importBankStatementCsv($_FILES['statement_csv'] ?? [], (int)$user['id']);
            Session::setFlash('success', "Bank statement {$res['batch_ref']} imported: {$res['row_count']} row(s), {$res['matched_count']} matched. Unmatched entries require manual verification.");
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/reconciliation'));
    }

    /**
     * 4.11 Refunds & Adjustments
     */
    public function refundsAdjustments(): void
    {
        $refunds = RefundAdjustment::listRefunds();
        $adjustments = RefundAdjustment::listAdjustments();
        $successfulTx = Database::fetchAll("
            SELECT pt.id, pt.transaction_ref, pt.receipt_number, pt.amount, pt.refunded_amount, pt.payment_method,
                   s.id as student_id, s.student_id as student_code, s.first_name, s.last_name,
                   fd.fee_name
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            LEFT JOIN fee_definitions fd ON fd.id = pt.fee_definition_id
            WHERE pt.payment_status IN ('Successful', 'Partially Refunded')
            ORDER BY pt.created_at DESC LIMIT 200
        ");
        $students = Student::all();

        View::render('admin.finance.refunds_adjustments', [
            'title'        => 'Refunds & Financial Adjustments | Elmwood Admin',
            'refunds'      => $refunds,
            'adjustments'  => $adjustments,
            'successfulTx' => $successfulTx,
            'students'     => $students,
        ], 'admin');
    }

    public function processRefund(): void
    {
        $user = Auth::user();
        try {
            RefundAdjustment::processRefund($_POST, (int)$user['id']);
            Session::setFlash('success', 'Refund processed, original transaction preserved, and student balance updated.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/refunds-adjustments'));
    }

    public function processAdjustment(): void
    {
        $user = Auth::user();
        try {
            RefundAdjustment::processAdjustment($_POST, (int)$user['id']);
            Session::setFlash('success', 'Financial adjustment recorded with complete audit trail.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }
        Router::redirect(View::url('/admin/finance/refunds-adjustments'));
    }

    public function ajaxStudentObligations(string $studentId): void
    {
        header('Content-Type: application/json');
        $obls = Database::fetchAll("
            SELECT sfo.id, sfo.assigned_amount, sfo.paid_amount, sfo.balance, sfo.status, fd.fee_name, fd.fee_code
            FROM student_fee_obligations sfo
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            WHERE sfo.student_id = ? AND sfo.is_active = 1
            ORDER BY sfo.id DESC
        ", [(int)$studentId]);

        $txs = Database::fetchAll("
            SELECT pt.id, pt.transaction_ref, pt.receipt_number, pt.amount, pt.student_fee_obligation_id
            FROM payment_transactions pt
            WHERE pt.student_id = ? AND pt.payment_status IN ('Successful', 'Partially Refunded')
            ORDER BY pt.id DESC
        ", [(int)$studentId]);

        echo json_encode(['success' => true, 'obligations' => $obls, 'transactions' => $txs]);
        exit;
    }

    /**
     * 4.12 Financial Reports
     */
    public function reports(): void
    {
        $ctx = $this->getFilterContext();
        $filters = [
            'academic_year_id' => !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : $ctx['yearId'],
            'term_id'          => !empty($_GET['term_id']) ? (int)$_GET['term_id'] : $ctx['termId'],
            'department_id'    => $_GET['department_id'] ?? '',
            'class_id'         => $_GET['class_id'] ?? '',
            'date_from'        => $_GET['date_from'] ?? '',
            'date_to'          => $_GET['date_to'] ?? '',
        ];

        $report = FinanceReport::buildReport($filters);

        View::render('admin.finance.reports', array_merge($ctx, [
            'title'   => 'Financial Reports | Elmwood Admin',
            'report'  => $report,
            'filters' => $filters,
        ]), 'admin');
    }

    public function exportReport(): void
    {
        $user = Auth::user();
        $format = ($_GET['format'] ?? 'excel') === 'pdf' ? 'pdf' : 'excel';
        $filters = [
            'academic_year_id' => !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : null,
            'term_id'          => !empty($_GET['term_id']) ? (int)$_GET['term_id'] : null,
            'department_id'    => $_GET['department_id'] ?? '',
            'class_id'         => $_GET['class_id'] ?? '',
            'date_from'        => $_GET['date_from'] ?? '',
            'date_to'          => $_GET['date_to'] ?? '',
        ];
        $report = FinanceReport::buildReport($filters);

        FinancialAuditLog::record((int)$user['id'], Auth::primaryRole(), 'financial_report_exported', 'report', $format, null, null, $filters);

        if ($format === 'pdf') {
            View::render('admin.finance.report_print', [
                'title'   => 'Elmwood Financial Report (' . date('d M Y') . ')',
                'report'  => $report,
                'filters' => $filters,
            ], null);
            return;
        }

        $filename = 'Elmwood_Financial_Report_' . date('Ymd_His') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "\xEF\xBB\xBF";
        echo "<html><head><meta charset='UTF-8'></head><body>";
        echo "<h2>ELMWOOD INTERNATIONAL SCHOOL - COMPREHENSIVE FINANCIAL REPORT</h2>";
        echo "<p>Generated: " . date('d M Y H:i') . " | Currency: GHS (GH&#8373;)</p>";
        $s = $report['summary'];
        echo "<table border='1'><tr><th>Metric</th><th>Value</th></tr>";
        echo "<tr><td>Total Fees Expected</td><td>{$s['total_fees_expected']}</td></tr>";
        echo "<tr><td>Total Confirmed Collected</td><td>{$s['total_confirmed_received']}</td></tr>";
        echo "<tr><td>Total Outstanding</td><td>{$s['total_outstanding']}</td></tr>";
        echo "<tr><td>Total Additional Fees</td><td>{$s['total_additional_fees']}</td></tr>";
        echo "<tr><td>Total Refunds</td><td>{$s['total_refunds']}</td></tr>";
        echo "<tr><td>Total Income Recorded</td><td>{$report['total_income']}</td></tr>";
        echo "<tr><td>Total Expenses Recorded</td><td>{$report['total_expense']}</td></tr>";
        echo "<tr><td>Net Position</td><td>{$report['net_position']}</td></tr>";
        echo "<tr><td>Fully Paid Students</td><td>{$s['fully_paid_students']}</td></tr>";
        echo "<tr><td>Partially Paid Students</td><td>{$s['partially_paid_students']}</td></tr>";
        echo "<tr><td>Not Paid Students</td><td>{$s['not_paid_students']}</td></tr>";
        echo "<tr><td>Overdue Accounts</td><td>{$s['overdue_students']}</td></tr>";
        echo "</table><br/>";

        echo "<h3>Student Fee Status Breakdown</h3>";
        echo "<table border='1'><tr><th>Student ID</th><th>Student Name</th><th>Class</th><th>Department</th><th>Total Due</th><th>Confirmed Paid</th><th>Outstanding</th><th>Status</th></tr>";
        foreach ($report['student_accounts'] as $sa) {
            echo "<tr><td>{$sa['student_code']}</td><td>" . View::e($sa['first_name'] . ' ' . $sa['last_name']) . "</td><td>" . View::e($sa['class_name']) . "</td><td>" . View::e($sa['department_name']) . "</td><td>{$sa['total_due']}</td><td>{$sa['total_confirmed_paid']}</td><td>{$sa['outstanding_balance']}</td><td>{$sa['payment_status']}</td></tr>";
        }
        echo "</table></body></html>";
        exit;
    }

    /**
     * Financial Audit Logs Viewer
     */
    public function auditLogs(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $filters = [
            'entity_type' => $_GET['entity_type'] ?? '',
            'action'      => $_GET['action'] ?? '',
            'date_from'   => $_GET['date_from'] ?? '',
            'date_to'     => $_GET['date_to'] ?? '',
        ];
        $result = FinancialAuditLog::list($filters, $page, 30);

        View::render('admin.finance.audit_logs', [
            'title'   => 'Financial Audit Trail | Elmwood Admin',
            'result'  => $result,
            'filters' => $filters,
        ], 'admin');
    }

    private function streamPrivateFile(string $relativePath, string $mime, string $downloadName): void
    {
        $base = realpath(dirname(__DIR__, 3) . '/storage/private_uploads');
        $full = realpath($base . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath));
        if (!$base || !$full || !str_starts_with($full, $base) || !is_file($full)) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }

        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . basename($downloadName) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }
}
