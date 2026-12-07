<?php
/**
 * Parent Fee & Payment Controller
 * Complete Parent Portal Fees & Payments Module (Sections 5.1 - 5.8)
 * Strictly enforces parent-child ownership on every request.
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Parent;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\FeeInstalment;
use App\Models\FinanceAccount;
use App\Models\FinanceNotice;
use App\Models\OfflinePaymentSubmission;
use App\Models\ParentModel;
use App\Models\PaymentTransaction;
use App\Services\PaystackService;

class FeeController
{
    private function getActiveChildContext(): ?array
    {
        $user = Auth::user();
        $parent = ParentModel::findByUserId((int)$user['id']);

        if (!$parent || empty($parent['children'])) {
            return null;
        }

        $activeChildId = isset($_GET['child_id'])
            ? (int)$_GET['child_id']
            : (int)Session::get('parent_active_child_id', 0);

        $activeChild = null;
        foreach ($parent['children'] as $c) {
            if ((int)$c['id'] === $activeChildId) {
                $activeChild = $c;
                break;
            }
        }

        // Security: never allow viewing an unrelated student via ?child_id=
        if (isset($_GET['child_id']) && !$activeChild && (int)$_GET['child_id'] > 0) {
            Session::setFlash('danger', 'Unauthorized access to unrelated student record.');
            Router::redirect(View::url('/parent/fees'));
            exit;
        }

        if (!$activeChild) {
            $activeChild = $parent['children'][0];
        }
        Session::set('parent_active_child_id', $activeChild['id']);

        $currentYear = AcademicYear::getCurrentYear();
        $currentTerm = AcademicYear::getCurrentTerm();

        return [
            'user'        => $user,
            'parent'      => $parent,
            'children'    => $parent['children'],
            'activeChild' => $activeChild,
            'yearId'      => $currentYear ? (int)$currentYear['id'] : 1,
            'termId'      => $currentTerm ? (int)$currentTerm['id'] : 1,
            'currentYear' => $currentYear,
            'currentTerm' => $currentTerm,
        ];
    }

    /**
     * 5.1 Parent Fee Overview Dashboard
     */
    public function index(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $detail = FinanceAccount::getStudentAccountDetail($studentId, $ctx['yearId'], $ctx['termId']);
        $paystack = new PaystackService();

        // Also compute quick summaries for all linked children so multi-child parents see at-a-glance status
        $childrenSummaries = [];
        foreach ($ctx['children'] as $ch) {
            $cId = (int)$ch['id'];
            $childrenSummaries[$cId] = FinanceAccount::recalculateStudentSummary($cId, $ctx['yearId'], $ctx['termId']);
        }

        View::render('parent.fees.index', array_merge($ctx, [
            'title'             => 'Fees & Payments | ' . $ctx['activeChild']['first_name'],
            'detail'            => $detail,
            'childrenSummaries' => $childrenSummaries,
            'paystackEnabled'   => $paystack->isConfigured(),
            'paystackMode'      => $paystack->getMode(),
        ]), 'parent');
    }

    /**
     * 5.2 My Children's Fee Breakdown
     */
    public function breakdown(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $detail = FinanceAccount::getStudentAccountDetail($studentId, $ctx['yearId'], $ctx['termId']);

        View::render('parent.fees.breakdown', array_merge($ctx, [
            'title'  => "My Children's Fees | " . $ctx['activeChild']['first_name'],
            'detail' => $detail,
        ]), 'parent');
    }

    /**
     * 5.3 Online Fee Payments Through Paystack (Review & Pay Screen)
     */
    public function payOnline(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $detail = FinanceAccount::getStudentAccountDetail($studentId, $ctx['yearId'], $ctx['termId']);
        $unpaidObligations = array_values(array_filter(
            $detail['obligations'],
            fn($o) => Money::compare($o['balance'], '0.00') > 0
        ));

        $selectedObligationId = (int)($_GET['obligation_id'] ?? ($unpaidObligations[0]['id'] ?? 0));
        $paystack = new PaystackService();

        View::render('parent.fees.pay_online', array_merge($ctx, [
            'title'                => 'Pay School Fees Online | Elmwood Parent Portal',
            'detail'               => $detail,
            'unpaidObligations'    => $unpaidObligations,
            'selectedObligationId' => $selectedObligationId,
            'paystackEnabled'      => $paystack->isConfigured(),
            'paystackMode'         => $paystack->getMode(),
        ]), 'parent');
    }

    /**
     * Initialize Paystack Checkout via Server-Side API
     */
    public function initiatePaystack(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)($_POST['student_id'] ?? $ctx['activeChild']['id']);
        $validIds = array_map('intval', array_column($ctx['children'], 'id'));
        if (!in_array($studentId, $validIds, true)) {
            Session::setFlash('danger', 'Unauthorized access to unrelated student.');
            Router::redirect(View::url('/parent/fees'));
            return;
        }

        $obligationId = (int)($_POST['student_fee_obligation_id'] ?? 0);
        $payOption = $_POST['pay_option'] ?? 'full';
        $instalmentId = !empty($_POST['instalment_id']) ? (int)$_POST['instalment_id'] : null;

        // Fetch obligation balance on backend (never trust client-submitted total!)
        $obl = Database::fetchOne(
            "SELECT * FROM student_fee_obligations WHERE id = ? AND student_id = ? AND is_active = 1",
            [$obligationId, $studentId]
        );
        if (!$obl) {
            Session::setFlash('danger', 'Selected fee was not found for this student.');
            Router::redirect(View::url('/parent/fees/pay?child_id=' . $studentId));
            return;
        }

        $amount = $payOption === 'partial'
            ? Money::normalize($_POST['partial_amount'] ?? '0')
            : Money::normalize($obl['balance']);

        $preferredChannel = !empty($_POST['payment_channel']) ? trim((string)$_POST['payment_channel']) : null;

        try {
            $paystack = new PaystackService();
            $init = $paystack->initializeForParent(
                (int)$ctx['parent']['id'],
                (int)$ctx['user']['id'],
                (string)$ctx['user']['email'],
                $studentId,
                $obligationId,
                $amount,
                $instalmentId,
                $preferredChannel
            );

            header('Location: ' . $init['authorization_url']);
            exit;
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
            Router::redirect(View::url('/parent/fees/pay?child_id=' . $studentId . '&obligation_id=' . $obligationId));
        }
    }

    /**
     * Paystack Redirect Callback
     * NEVER trusts query parameters alone — always calls Paystack /transaction/verify/:reference
     */
    public function paystackCallback(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $reference = trim((string)($_GET['reference'] ?? $_GET['trxref'] ?? ''));
        if ($reference === '') {
            Session::setFlash('danger', 'Missing payment reference from Paystack.');
            Router::redirect(View::url('/parent/fees'));
            return;
        }

        // Verify ownership before verifying
        $tx = PaymentTransaction::findByReference($reference);
        $validIds = array_map('intval', array_column($ctx['children'], 'id'));
        if (!$tx || !in_array((int)$tx['student_id'], $validIds, true)) {
            Session::setFlash('danger', 'Unauthorized or unknown transaction reference.');
            Router::redirect(View::url('/parent/fees'));
            return;
        }

        try {
            $paystack = new PaystackService();
            $result = $paystack->verifyAndSettle($reference);

            if ($result['success']) {
                Session::setFlash('success', 'Payment verified successfully! Official Receipt: ' . ($result['receipt_number'] ?? ''));
                Router::redirect(View::url('/parent/fees/receipt/' . $result['transaction_id'] . '?child_id=' . $tx['student_id']));
            } else {
                Session::setFlash('danger', $result['message'] ?? 'Payment verification failed or was cancelled.');
                Router::redirect(View::url('/parent/fees/history?child_id=' . $tx['student_id']));
            }
        } catch (\Throwable $e) {
            Session::setFlash('danger', 'Error verifying payment: ' . $e->getMessage());
            Router::redirect(View::url('/parent/fees/history?child_id=' . $tx['student_id']));
        }
    }

    /**
     * 5.5 Report a Payment / Upload Offline Receipt
     */
    public function reportPayment(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $detail = FinanceAccount::getStudentAccountDetail($studentId, $ctx['yearId'], $ctx['termId']);
        $unpaidObligations = array_values(array_filter(
            $detail['obligations'],
            fn($o) => Money::compare($o['balance'], '0.00') > 0
        ));
        $submissions = OfflinePaymentSubmission::forParent((int)$ctx['parent']['id'], $studentId);

        View::render('parent.fees.report_payment', array_merge($ctx, [
            'title'             => 'Report Offline Payment | Elmwood Parent Portal',
            'unpaidObligations' => $unpaidObligations,
            'submissions'       => $submissions,
            'selectedOblId'     => (int)($_GET['obligation_id'] ?? ($unpaidObligations[0]['id'] ?? 0)),
        ]), 'parent');
    }

    public function submitReportPayment(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $v = Validator::make($_POST, [
            'student_id'                => 'required|numeric',
            'student_fee_obligation_id' => 'required|numeric',
            'amount_submitted'          => 'required|numeric',
            'payment_method'            => 'required',
            'payment_date'              => 'required',
            'transaction_reference'     => 'required',
        ]);

        if ($v->fails()) {
            Session::setFlash('danger', $v->firstError());
            Router::redirect(View::url('/parent/fees/report-payment'));
            return;
        }

        try {
            OfflinePaymentSubmission::submit(
                $_POST,
                $_FILES['receipt_file'] ?? [],
                (int)$ctx['parent']['id'],
                (int)$ctx['user']['id']
            );
            Session::setFlash('success', 'Your payment has been submitted and is awaiting verification by the school.');
        } catch (\Throwable $e) {
            Session::setFlash('danger', $e->getMessage());
        }

        Router::redirect(View::url('/parent/fees/report-payment?child_id=' . (int)$_POST['student_id']));
    }

    /**
     * 5.6 Parent Payment History
     */
    public function history(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $filterChild = isset($_GET['filter_child_id']) && $_GET['filter_child_id'] !== ''
            ? (int)$_GET['filter_child_id'] : null;

        if ($filterChild !== null) {
            $validIds = array_map('intval', array_column($ctx['children'], 'id'));
            if (!in_array($filterChild, $validIds, true)) {
                Session::setFlash('danger', 'Unauthorized child filter.');
                Router::redirect(View::url('/parent/fees/history'));
                return;
            }
        }

        $filters = [
            'student_id'     => $filterChild,
            'payment_status' => $_GET['payment_status'] ?? '',
            'date_from'      => $_GET['date_from'] ?? '',
            'date_to'        => $_GET['date_to'] ?? '',
            'search'         => $_GET['search'] ?? '',
        ];

        $transactions = PaymentTransaction::forParent((int)$ctx['parent']['id'], $filters);
        $offlineSubmissions = OfflinePaymentSubmission::forParent((int)$ctx['parent']['id'], $filterChild);

        View::render('parent.fees.history', array_merge($ctx, [
            'title'              => 'Payment History & Receipts | Elmwood Parent Portal',
            'transactions'       => $transactions,
            'offlineSubmissions' => $offlineSubmissions,
            'filters'            => $filters,
        ]), 'parent');
    }

    /**
     * 5.7 Parent Fee Notices & Updates
     */
    public function notices(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $notices = FinanceNotice::forParentUser((int)$ctx['user']['id'], (int)$ctx['activeChild']['id']);

        View::render('parent.fees.notices', array_merge($ctx, [
            'title'   => 'Fee Notices & Updates | Elmwood Parent Portal',
            'notices' => $notices,
        ]), 'parent');
    }

    public function markNoticeRead(string $id): void
    {
        $user = Auth::user();
        FinanceNotice::markRead((int)$id, (int)$user['id']);
        Router::redirect(View::url('/parent/fees/notices'));
    }

    /**
     * 5.8 Parent Instalment Schedule
     */
    public function schedule(): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $studentId = (int)$ctx['activeChild']['id'];
        $instalments = FeeInstalment::getScheduleForStudent($studentId, $ctx['yearId'], $ctx['termId']);

        View::render('parent.fees.schedule', array_merge($ctx, [
            'title'       => 'Payment Instalment Schedule | Elmwood Parent Portal',
            'instalments' => $instalments,
        ]), 'parent');
    }

    /**
     * Official Payment Receipt (only verified/successful payments for linked children)
     */
    public function receipt(string $id): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $tx = PaymentTransaction::findDetailed((int)$id);
        if (!$tx) {
            Session::setFlash('danger', 'Receipt not found.');
            Router::redirect(View::url('/parent/fees/history'));
            return;
        }

        $validChildIds = array_map('intval', array_column($ctx['children'], 'id'));
        if (!in_array((int)$tx['student_id'], $validChildIds, true)) {
            Session::setFlash('danger', 'Unauthorized access to receipt record.');
            Router::redirect(View::url('/parent/fees'));
            return;
        }

        if (!in_array($tx['payment_status'], ['Successful', 'Partially Refunded', 'Refunded'], true) || $tx['verification_status'] !== 'Verified') {
            Session::setFlash('warning', 'Official receipts are only available for confirmed and verified payments.');
            Router::redirect(View::url('/parent/fees/history'));
            return;
        }

        View::render('parent.fees.receipt', array_merge($ctx, [
            'title' => 'Official Receipt ' . ($tx['receipt_number'] ?: $tx['transaction_ref']),
            'tx'    => $tx,
        ]), 'parent');
    }

    /**
     * Securely view parent's own uploaded offline receipt
     */
    public function viewSubmissionReceipt(string $id): void
    {
        $ctx = $this->getActiveChildContext();
        if (!$ctx) {
            http_response_code(403);
            exit;
        }

        $sub = OfflinePaymentSubmission::find((int)$id);
        if (!$sub || (int)$sub['parent_id'] !== (int)$ctx['parent']['id']) {
            http_response_code(403);
            echo 'Unauthorized access to uploaded receipt.';
            return;
        }

        $base = realpath(dirname(__DIR__, 3) . '/storage/private_uploads');
        $full = realpath($base . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $sub['receipt_file_path']));
        if (!$base || !$full || !str_starts_with($full, $base) || !is_file($full)) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }

        header('Content-Type: ' . $sub['receipt_mime_type']);
        header('Content-Disposition: inline; filename="' . basename($sub['receipt_original_name']) . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }
}
