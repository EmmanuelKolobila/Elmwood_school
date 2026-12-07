<?php
/**
 * Financial Reports Model
 * Generates comprehensive real-database reports across academic years, terms, classes,
 * departments, fee scopes, payment methods, income, expenses, refunds, and time periods.
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\Money;

class FinanceReport
{
    public static function buildReport(array $filters = []): array
    {
        $yearId = !empty($filters['academic_year_id']) ? (int)$filters['academic_year_id'] : null;
        $termId = !empty($filters['term_id']) ? (int)$filters['term_id'] : null;
        $deptId = !empty($filters['department_id']) ? (int)$filters['department_id'] : null;
        $classId = !empty($filters['class_id']) ? (int)$filters['class_id'] : null;
        $dateFrom = !empty($filters['date_from']) ? $filters['date_from'] : null;
        $dateTo = !empty($filters['date_to']) ? $filters['date_to'] : null;

        $summary = FinanceAccount::getDashboardStatistics([
            'academic_year_id' => $yearId,
            'term_id'          => $termId,
            'department_id'    => $deptId,
            'class_id'         => $classId,
        ]);

        // Collections by Academic Year
        $byYear = Database::fetchAll("
            SELECT y.name as label,
                   COALESCE(SUM(sfas.total_due), 0.00) as expected,
                   COALESCE(SUM(sfas.total_confirmed_paid), 0.00) as collected,
                   COALESCE(SUM(sfas.outstanding_balance), 0.00) as outstanding
            FROM academic_years y
            LEFT JOIN student_fee_account_summaries sfas ON sfas.academic_year_id = y.id
            GROUP BY y.id
            ORDER BY y.start_date DESC
        ");

        // Collections by Term
        $byTerm = Database::fetchAll("
            SELECT CONCAT(y.name, ' - ', t.name) as label,
                   COALESCE(SUM(sfas.total_due), 0.00) as expected,
                   COALESCE(SUM(sfas.total_confirmed_paid), 0.00) as collected,
                   COALESCE(SUM(sfas.outstanding_balance), 0.00) as outstanding
            FROM academic_terms t
            JOIN academic_years y ON y.id = t.academic_year_id
            LEFT JOIN student_fee_account_summaries sfas ON sfas.term_id = t.id
            " . ($yearId ? "WHERE y.id = " . $yearId : "") . "
            GROUP BY t.id
            ORDER BY y.start_date DESC, t.term_number ASC
        ");

        // Collections by Class
        $classWhere = ['1=1'];
        $classParams = [];
        if ($yearId) { $classWhere[] = 'sfas.academic_year_id = ?'; $classParams[] = $yearId; }
        if ($termId) { $classWhere[] = 'sfas.term_id = ?'; $classParams[] = $termId; }
        $byClass = Database::fetchAll("
            SELECT CONCAT(c.name, ' (', c.nickname, ')') as label,
                   d.name as department_name,
                   COUNT(DISTINCT s.id) as student_count,
                   COALESCE(SUM(sfas.total_due), 0.00) as expected,
                   COALESCE(SUM(sfas.total_confirmed_paid), 0.00) as collected,
                   COALESCE(SUM(sfas.outstanding_balance), 0.00) as outstanding
            FROM classes c
            JOIN departments d ON d.id = c.department_id
            LEFT JOIN students s ON s.current_class_id = c.id AND s.status = 'Active'
            LEFT JOIN student_fee_account_summaries sfas ON sfas.student_id = s.id AND " . implode(' AND ', $classWhere) . "
            GROUP BY c.id
            ORDER BY d.sort_order ASC, c.sort_order ASC
        ", $classParams);

        // Collections by Department
        $byDept = Database::fetchAll("
            SELECT d.name as label,
                   COUNT(DISTINCT s.id) as student_count,
                   COALESCE(SUM(sfas.total_due), 0.00) as expected,
                   COALESCE(SUM(sfas.total_confirmed_paid), 0.00) as collected,
                   COALESCE(SUM(sfas.outstanding_balance), 0.00) as outstanding
            FROM departments d
            LEFT JOIN students s ON s.department_id = d.id AND s.status = 'Active'
            LEFT JOIN student_fee_account_summaries sfas ON sfas.student_id = s.id AND " . implode(' AND ', $classWhere) . "
            GROUP BY d.id
            ORDER BY d.sort_order ASC
        ", $classParams);

        // Additional Fees & Examination Fees Report
        $fdWhere = ["fd.fee_scope = 'Additional'"];
        $fdParams = [];
        if ($yearId) { $fdWhere[] = 'fd.academic_year_id = ?'; $fdParams[] = $yearId; }
        if ($termId) { $fdWhere[] = 'fd.term_id = ?'; $fdParams[] = $termId; }
        $additionalReport = Database::fetchAll("
            SELECT fd.fee_code, fd.fee_name, fd.fee_category, fd.amount as unit_amount,
                   COUNT(sfo.id) as assigned_students,
                   COALESCE(SUM(sfo.assigned_amount), 0.00) as expected,
                   COALESCE(SUM(sfo.paid_amount), 0.00) as collected,
                   COALESCE(SUM(sfo.balance), 0.00) as outstanding
            FROM fee_definitions fd
            LEFT JOIN student_fee_obligations sfo ON sfo.fee_definition_id = fd.id AND sfo.is_active = 1
            WHERE " . implode(' AND ', $fdWhere) . "
            GROUP BY fd.id
            ORDER BY fd.created_at DESC
        ", $fdParams);

        $examReport = array_values(array_filter($additionalReport, fn($r) => $r['fee_category'] === 'Examination Fees'));

        // Date-scoped transactions for Daily, Weekly, Monthly, Payment Method reports
        $txWhere = ["pt.payment_status IN ('Successful','Partially Refunded')", "pt.verification_status = 'Verified'"];
        $txParams = [];
        if ($yearId) { $txWhere[] = 'pt.academic_year_id = ?'; $txParams[] = $yearId; }
        if ($termId) { $txWhere[] = 'pt.term_id = ?'; $txParams[] = $termId; }
        if ($dateFrom) { $txWhere[] = 'pt.payment_date >= ?'; $txParams[] = $dateFrom; }
        if ($dateTo) { $txWhere[] = 'pt.payment_date <= ?'; $txParams[] = $dateTo; }
        $txWhereSql = implode(' AND ', $txWhere);

        $dailyCollections = Database::fetchAll("
            SELECT pt.payment_date as period_label, COUNT(*) as tx_count, COALESCE(SUM(pt.amount), 0.00) as total_amount
            FROM payment_transactions pt
            WHERE {$txWhereSql}
            GROUP BY pt.payment_date
            ORDER BY pt.payment_date DESC
            LIMIT 31
        ", $txParams);

        $weeklyCollections = Database::fetchAll("
            SELECT DATE_FORMAT(pt.payment_date, '%x-W%v') as period_label, COUNT(*) as tx_count, COALESCE(SUM(pt.amount), 0.00) as total_amount
            FROM payment_transactions pt
            WHERE {$txWhereSql}
            GROUP BY DATE_FORMAT(pt.payment_date, '%x-W%v')
            ORDER BY period_label DESC
            LIMIT 16
        ", $txParams);

        $monthlyCollections = Database::fetchAll("
            SELECT DATE_FORMAT(pt.payment_date, '%Y-%m') as period_label, COUNT(*) as tx_count, COALESCE(SUM(pt.amount), 0.00) as total_amount
            FROM payment_transactions pt
            WHERE {$txWhereSql}
            GROUP BY DATE_FORMAT(pt.payment_date, '%Y-%m')
            ORDER BY period_label DESC
            LIMIT 24
        ", $txParams);

        // Income & Expense totals
        $incFilters = ['date_from' => $dateFrom, 'date_to' => $dateTo];
        $incomeRows = IncomeExpense::listIncome($incFilters);
        $expenseRows = IncomeExpense::listExpenses($incFilters);

        $totalIncome = '0.00';
        foreach ($incomeRows as $ir) {
            $totalIncome = Money::add($totalIncome, $ir['amount']);
        }
        $totalExpense = '0.00';
        foreach ($expenseRows as $er) {
            $totalExpense = Money::add($totalExpense, $er['amount']);
        }

        // Verification & Refund reports
        $verificationCounts = Database::fetchOne("
            SELECT
                SUM(CASE WHEN status = 'Pending Verification' THEN 1 ELSE 0 END) as pending_cnt,
                SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved_cnt,
                SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected_cnt,
                COALESCE(SUM(CASE WHEN status = 'Approved' THEN amount_submitted ELSE 0 END), 0.00) as approved_amt
            FROM offline_payment_submissions
        ");

        $refunds = RefundAdjustment::listRefunds();

        // Student status lists
        $studentAccounts = FinanceAccount::getStudentAccounts([
            'academic_year_id' => $yearId ?: 1,
            'term_id'          => $termId ?: 1,
            'department_id'    => $deptId,
            'class_id'         => $classId,
        ], 1, 500)['rows'];

        return [
            'summary'             => $summary,
            'by_year'             => $byYear,
            'by_term'             => $byTerm,
            'by_class'            => $byClass,
            'by_department'       => $byDept,
            'additional_report'   => $additionalReport,
            'exam_report'         => $examReport,
            'daily_collections'   => $dailyCollections,
            'weekly_collections'  => $weeklyCollections,
            'monthly_collections' => $monthlyCollections,
            'income_rows'         => $incomeRows,
            'expense_rows'        => $expenseRows,
            'total_income'        => $totalIncome,
            'total_expense'       => $totalExpense,
            'net_position'        => Money::sub($totalIncome, $totalExpense),
            'verification_counts' => $verificationCounts,
            'refunds'             => $refunds,
            'student_accounts'    => $studentAccounts,
        ];
    }
}
