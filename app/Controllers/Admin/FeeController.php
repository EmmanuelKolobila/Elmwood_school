<?php
/**
 * Legacy Admin Fee Controller Compatibility Bridge
 * Routes legacy /admin/fees/* paths cleanly into the unified Finance & Accounts system
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Router;
use App\Helpers\View;

class FeeController
{
    public function index(): void
    {
        (new FinanceController())->dashboard();
    }

    public function structures(): void
    {
        Router::redirect(View::url('/admin/finance/academic-fees'));
    }

    public function storeStructure(): void
    {
        Router::redirect(View::url('/admin/finance/academic-fees'));
    }

    public function deleteStructure(string $id): void
    {
        Router::redirect(View::url('/admin/finance/academic-fees'));
    }

    public function notices(): void
    {
        Router::redirect(View::url('/admin/finance/notices'));
    }

    public function storeNotice(): void
    {
        Router::redirect(View::url('/admin/finance/notices'));
    }

    public function recordPayment(): void
    {
        $studentId = isset($_GET['student_id']) ? '?student_id=' . (int)$_GET['student_id'] : '';
        Router::redirect(View::url('/admin/finance/record-payment' . $studentId));
    }

    public function savePayment(): void
    {
        (new FinanceController())->saveManualPayment();
    }

    public function receipt(string $id): void
    {
        (new FinanceController())->receipt($id);
    }

    public function studentLedger(string $studentId): void
    {
        Router::redirect(View::url('/admin/finance/accounts/' . (int)$studentId));
    }
}
