<?php
/**
 * Admin Fee Controller
 * Fee structures, term billing notices, manual payment records, and receipts
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\FeeStructure;
use App\Models\FeeNotice;
use App\Models\StudentFeeRecord;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Department;
use App\Models\AcademicYear;

class FeeController
{
    /**
     * Fee Management Dashboard & Overview
     */
    public function index(): void
    {
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();
        $yearId = $currentYear ? (int)$currentYear['id'] : 1;
        $termId = $currentTerm ? (int)$currentTerm['id'] : 1;

        $summary = StudentFeeRecord::getOverallSummary($yearId, $termId);
        $recentPayments = FeePayment::recent(10);
        $notices = FeeNotice::all($yearId, $termId);

        View::render('admin.fees.index', [
            'title'          => 'Fee Management & Accounts | Elmwood Admin',
            'currentYear'    => $currentYear,
            'currentTerm'    => $currentTerm,
            'summary'        => $summary,
            'recentPayments' => $recentPayments,
            'notices'        => $notices,
        ], 'admin');
    }

    /**
     * Manage Fee Structures / Tariffs
     */
    public function structures(): void
    {
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();
        $yearId = $currentYear ? (int)$currentYear['id'] : 1;
        $termId = $currentTerm ? (int)$currentTerm['id'] : 1;

        $structures = FeeStructure::all($yearId, $termId);
        $departments = Department::all();
        $classes = SchoolClass::all();

        View::render('admin.fees.structures', [
            'title'       => 'Fee Structures & Tariffs | Elmwood Admin',
            'currentYear' => $currentYear,
            'currentTerm' => $currentTerm,
            'structures'  => $structures,
            'departments' => $departments,
            'classes'     => $classes,
        ], 'admin');
    }

    /**
     * Store new fee structure item
     */
    public function storeStructure(): void
    {
        $validator = Validator::make($_POST, [
            'fee_title' => 'required',
            'amount'    => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/fees/structures'));
            return;
        }

        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();

        FeeStructure::create([
            'academic_year_id' => $currentYear ? (int)$currentYear['id'] : 1,
            'term_id'          => $currentTerm ? (int)$currentTerm['id'] : 1,
            'department_id'    => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
            'class_id'         => !empty($_POST['class_id']) ? (int)$_POST['class_id'] : null,
            'fee_title'        => trim($_POST['fee_title']),
            'amount'           => (float)$_POST['amount'],
            'description'      => trim($_POST['description'] ?? ''),
        ]);

        Session::setFlash('success', 'Fee structure tariff added successfully.');
        Router::redirect(View::url('/admin/fees/structures'));
    }

    /**
     * Delete fee structure item
     */
    public function deleteStructure(string $id): void
    {
        FeeStructure::delete((int)$id);
        Session::setFlash('success', 'Fee structure item removed.');
        Router::redirect(View::url('/admin/fees/structures'));
    }

    /**
     * Fee Notices / Invoicing Hub
     */
    public function notices(): void
    {
        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();
        $yearId = $currentYear ? (int)$currentYear['id'] : 1;
        $termId = $currentTerm ? (int)$currentTerm['id'] : 1;

        $notices = FeeNotice::all($yearId, $termId);
        $classes = SchoolClass::all();

        View::render('admin.fees.notices', [
            'title'       => 'Fee Notices & Term Billing | Elmwood Admin',
            'currentYear' => $currentYear,
            'currentTerm' => $currentTerm,
            'notices'     => $notices,
            'classes'     => $classes,
        ], 'admin');
    }

    /**
     * Store and broadcast term fee notice
     */
    public function storeNotice(): void
    {
        $user = Auth::user();
        $validator = Validator::make($_POST, [
            'title'    => 'required',
            'amount'   => 'required',
            'due_date' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/fees/notices'));
            return;
        }

        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();

        $targetType = $_POST['target_type'] ?? 'All Parents';
        $targetId = ($targetType === 'Class' && !empty($_POST['target_class_id'])) ? (int)$_POST['target_class_id'] : null;

        $noticeId = FeeNotice::create([
            'academic_year_id' => $currentYear ? (int)$currentYear['id'] : 1,
            'term_id'          => $currentTerm ? (int)$currentTerm['id'] : 1,
            'target_type'      => $targetType,
            'target_id'        => $targetId,
            'title'            => trim($_POST['title']),
            'description'      => trim($_POST['description'] ?? ''),
            'amount'           => (float)$_POST['amount'],
            'due_date'         => $_POST['due_date'],
            'payment_instructions' => trim($_POST['payment_instructions'] ?? ''),
            'created_by'       => (int)$user['id'],
        ]);

        Session::setFlash('success', 'Fee notice published. Individual student fee records and invoices generated.');
        Router::redirect(View::url('/admin/fees/notices'));
    }

    /**
     * Manual Payment Entry Screen
     */
    public function recordPayment(): void
    {
        $studentId = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
        $selectedStudent = null;
        $unpaidFeeRecords = [];

        if ($studentId > 0) {
            $selectedStudent = Student::find($studentId);
            if ($selectedStudent) {
                // Fetch unpaid or partially paid fee records
                $unpaidFeeRecords = Database::fetchAll("
                    SELECT sfr.*, fn.notice_number, fn.title as notice_title, fn.due_date
                    FROM student_fee_records sfr
                    JOIN fee_notices fn ON fn.id = sfr.fee_notice_id
                    WHERE sfr.student_id = ? AND sfr.balance > 0.00
                    ORDER BY fn.due_date ASC
                ", [$studentId]);
            }
        }

        $students = Student::all(['status' => 'Active']);

        View::render('admin.fees.record_payment', [
            'title'             => 'Record Manual Fee Payment | Elmwood Admin',
            'students'          => $students,
            'selectedStudent'   => $selectedStudent,
            'studentId'         => $studentId,
            'unpaidFeeRecords'  => $unpaidFeeRecords,
        ], 'admin');
    }

    /**
     * Save manual payment submission
     */
    public function savePayment(): void
    {
        $user = Auth::user();
        $validator = Validator::make($_POST, [
            'student_fee_record_id' => 'required',
            'amount_paid'           => 'required',
            'payment_date'          => 'required',
            'payment_method_note'   => 'required',
            'reference_number'      => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/fees/record-payment?student_id=' . ($_POST['student_id'] ?? 0)));
            return;
        }

        try {
            $paymentId = FeePayment::recordPayment($_POST, (int)$user['id']);
            Session::setFlash('success', 'Fee payment recorded successfully. Receipt generated.');
            Router::redirect(View::url('/admin/fees/receipt/' . $paymentId));
        } catch (\Throwable $e) {
            Session::setFlash('danger', 'Error processing payment: ' . $e->getMessage());
            Router::redirect(View::url('/admin/fees/record-payment'));
        }
    }

    /**
     * Official Printable Receipt View
     */
    public function receipt(string $id): void
    {
        $payment = FeePayment::find((int)$id);
        if (!$payment) {
            Session::setFlash('danger', 'Receipt record not found.');
            Router::redirect(View::url('/admin/fees'));
            return;
        }

        View::render('admin.fees.receipt', [
            'title'   => 'Official Receipt ' . $payment['receipt_number'] . ' | Elmwood School',
            'payment' => $payment,
        ], 'admin');
    }

    /**
     * Student Fee Ledger & Account Statement
     */
    public function studentLedger(string $studentId): void
    {
        $sId = (int)$studentId;
        $student = Student::find($sId);

        if (!$student) {
            Session::setFlash('danger', 'Student record not found.');
            Router::redirect(View::url('/admin/fees'));
            return;
        }

        $summary = StudentFeeRecord::getStudentBalanceSummary($sId);
        $feeRecords = StudentFeeRecord::forStudent($sId);
        $payments = FeePayment::forStudent($sId);

        View::render('admin.fees.ledger', [
            'title'      => 'Fee Statement: ' . $student['first_name'] . ' ' . $student['last_name'] . ' | Elmwood Admin',
            'student'    => $student,
            'summary'    => $summary,
            'feeRecords' => $feeRecords,
            'payments'   => $payments,
        ], 'admin');
    }
}
