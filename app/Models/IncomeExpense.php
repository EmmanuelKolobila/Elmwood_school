<?php
/**
 * School Income & Expenses Model
 * Strictly separated from student fee balances; all entries and edits are audited
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;

class IncomeExpense
{
    public const INCOME_CATEGORIES = [
        'Tuition Fees',
        'Additional Fees',
        'Admissions & Registration',
        'Donations & Grants',
        'Facility Rental',
        'Uniform & Books Sales',
        'Other Approved Income',
    ];

    public const EXPENSE_CATEGORIES = [
        'Salaries & Staff Welfare',
        'Utilities & Internet',
        'Teaching & Learning Supplies',
        'Campus Maintenance & Repairs',
        'ICT & Equipment',
        'Feeding & Catering',
        'Transport & Fuel',
        'Excursions & Sports Events',
        'Administrative & Professional Fees',
        'Other Approved Expenses',
    ];

    public static function listIncome(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['category'])) {
            $where[] = 'sir.category = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['source_type'])) {
            $where[] = 'sir.source_type = ?';
            $params[] = $filters['source_type'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'sir.income_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'sir.income_date <= ?';
            $params[] = $filters['date_to'];
        }

        return Database::fetchAll("
            SELECT sir.*, u.first_name as recorder_first, u.last_name as recorder_last
            FROM school_income_records sir
            JOIN users u ON u.id = sir.recorded_by
            WHERE " . implode(' AND ', $where) . "
            ORDER BY sir.income_date DESC, sir.id DESC
        ", $params);
    }

    public static function listExpenses(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['category'])) {
            $where[] = 'ser.category = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'ser.expense_date >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'ser.expense_date <= ?';
            $params[] = $filters['date_to'];
        }

        return Database::fetchAll("
            SELECT ser.*, u.first_name as recorder_first, u.last_name as recorder_last
            FROM school_expense_records ser
            JOIN users u ON u.id = ser.recorded_by
            WHERE " . implode(' AND ', $where) . "
            ORDER BY ser.expense_date DESC, ser.id DESC
        ", $params);
    }

    public static function createIncome(array $data, int $userId): int
    {
        $amount = Money::normalize($data['amount'] ?? '0');
        if (Money::compare($amount, '0.00') <= 0) {
            throw new \InvalidArgumentException('Income amount must be greater than zero.');
        }

        $ref = 'INC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        Database::query("
            INSERT INTO school_income_records (
                income_ref, title, category, source_type, amount, income_date,
                payment_method, reference_number, notes, recorded_by, created_at
            ) VALUES (?, ?, ?, 'Other Approved Income', ?, ?, ?, ?, ?, ?, NOW())
        ", [
            $ref,
            trim($data['title']),
            trim($data['category']),
            $amount,
            $data['income_date'] ?? date('Y-m-d'),
            trim($data['payment_method'] ?? 'Bank Transfer'),
            trim($data['reference_number'] ?? $ref),
            trim($data['notes'] ?? ''),
            $userId,
        ]);

        $id = (int)Database::lastInsertId();
        FinancialAuditLog::record($userId, Auth::primaryRole(), 'income_created', 'school_income', (string)$id, null, null, ['ref' => $ref, 'title' => $data['title'], 'amount' => $amount]);
        return $id;
    }

    public static function updateIncome(int $id, array $data, int $userId): void
    {
        $existing = Database::fetchOne("SELECT * FROM school_income_records WHERE id = ?", [$id]);
        if (!$existing) {
            throw new \InvalidArgumentException('Income record not found.');
        }
        if (!empty($existing['related_transaction_id'])) {
            throw new \RuntimeException('Auto-recorded student fee income cannot be manually altered. Use Refunds & Adjustments instead.');
        }

        $amount = Money::normalize($data['amount'] ?? $existing['amount']);
        Database::query("
            UPDATE school_income_records
            SET title = ?, category = ?, amount = ?, income_date = ?, payment_method = ?,
                reference_number = ?, notes = ?, updated_by = ?, updated_at = NOW()
            WHERE id = ?
        ", [
            trim($data['title']),
            trim($data['category']),
            $amount,
            $data['income_date'] ?? $existing['income_date'],
            trim($data['payment_method'] ?? $existing['payment_method']),
            trim($data['reference_number'] ?? $existing['reference_number']),
            trim($data['notes'] ?? ''),
            $userId,
            $id,
        ]);

        FinancialAuditLog::record($userId, Auth::primaryRole(), 'income_updated', 'school_income', (string)$id, null, $existing, $data);
    }

    public static function createExpense(array $data, ?array $file, int $userId): int
    {
        $amount = Money::normalize($data['amount'] ?? '0');
        if (Money::compare($amount, '0.00') <= 0) {
            throw new \InvalidArgumentException('Expense amount must be greater than zero.');
        }

        $doc = ['path' => null, 'original_name' => null, 'mime_type' => null];
        if (!empty($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $doc = OfflinePaymentSubmission::storePrivateReceipt($file);
        }

        $ref = 'EXP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        Database::query("
            INSERT INTO school_expense_records (
                expense_ref, title, description, category, amount, expense_date,
                payment_method, vendor_or_recipient, reference_number,
                supporting_doc_path, supporting_doc_name, supporting_doc_mime, recorded_by, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ", [
            $ref,
            trim($data['title']),
            trim($data['description'] ?? ''),
            trim($data['category']),
            $amount,
            $data['expense_date'] ?? date('Y-m-d'),
            trim($data['payment_method'] ?? 'Bank Transfer'),
            trim($data['vendor_or_recipient']),
            trim($data['reference_number'] ?? $ref),
            $doc['path'],
            $doc['original_name'],
            $doc['mime_type'],
            $userId,
        ]);

        $id = (int)Database::lastInsertId();
        FinancialAuditLog::record($userId, Auth::primaryRole(), 'expense_created', 'school_expense', (string)$id, null, null, ['ref' => $ref, 'title' => $data['title'], 'amount' => $amount, 'vendor' => $data['vendor_or_recipient']]);
        return $id;
    }

    public static function updateExpense(int $id, array $data, int $userId): void
    {
        $existing = Database::fetchOne("SELECT * FROM school_expense_records WHERE id = ?", [$id]);
        if (!$existing) {
            throw new \InvalidArgumentException('Expense record not found.');
        }
        $amount = Money::normalize($data['amount'] ?? $existing['amount']);
        Database::query("
            UPDATE school_expense_records
            SET title = ?, description = ?, category = ?, amount = ?, expense_date = ?,
                payment_method = ?, vendor_or_recipient = ?, reference_number = ?, updated_by = ?, updated_at = NOW()
            WHERE id = ?
        ", [
            trim($data['title']),
            trim($data['description'] ?? ''),
            trim($data['category']),
            $amount,
            $data['expense_date'] ?? $existing['expense_date'],
            trim($data['payment_method'] ?? $existing['payment_method']),
            trim($data['vendor_or_recipient']),
            trim($data['reference_number'] ?? $existing['reference_number']),
            $userId,
            $id,
        ]);

        FinancialAuditLog::record($userId, Auth::primaryRole(), 'expense_updated', 'school_expense', (string)$id, null, $existing, $data);
    }

    public static function findExpense(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM school_expense_records WHERE id = ?", [$id]);
    }
}
