<?php
/**
 * Finance Account & Calculation Engine
 * Authoritative backend calculations using exact decimal math (Money helper)
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\Money;

class FinanceAccount
{
    /**
     * Recalculate a single student_fee_obligation from active payment allocations & adjustments
     */
    public static function recalculateObligation(int $obligationId): ?array
    {
        $obl = Database::fetchOne("SELECT * FROM student_fee_obligations WHERE id = ?", [$obligationId]);
        if (!$obl) {
            return null;
        }

        // Sum confirmed active allocations ONLY (never pending/failed/rejected)
        $paidSum = Database::fetchColumn("
            SELECT COALESCE(SUM(pa.allocated_amount), 0.00)
            FROM payment_allocations pa
            JOIN payment_transactions pt ON pt.id = pa.payment_transaction_id
            WHERE pa.student_fee_obligation_id = ?
              AND pa.status = 'Active'
              AND pt.payment_status IN ('Successful', 'Partially Refunded')
              AND pt.verification_status = 'Verified'
        ", [$obligationId]);

        $paidAmount = Money::normalize($paidSum);
        $assigned = Money::normalize($obl['assigned_amount']);
        $adjustment = Money::normalize($obl['adjustment_amount']);

        // Balance = max(0, assigned - paid - adjustment)
        $effectiveSettled = Money::add($paidAmount, $adjustment);
        $balance = Money::maxZero(Money::sub($assigned, $effectiveSettled));

        $today = date('Y-m-d');
        if (Money::compare($balance, '0.00') <= 0) {
            $status = 'Fully Paid';
        } elseif (!empty($obl['deadline']) && $obl['deadline'] < $today) {
            $status = 'Overdue';
        } elseif (Money::compare($paidAmount, '0.00') > 0 || Money::compare($adjustment, '0.00') > 0) {
            $status = 'Partially Paid';
        } else {
            $status = 'Not Paid';
        }

        Database::query("
            UPDATE student_fee_obligations
            SET paid_amount = ?, balance = ?, status = ?, updated_at = NOW()
            WHERE id = ?
        ", [$paidAmount, $balance, $status, $obligationId]);

        // Sync any instalment breakdown for this obligation
        FeeInstalment::syncForObligation($obligationId);

        return Database::fetchOne("SELECT * FROM student_fee_obligations WHERE id = ?", [$obligationId]);
    }

    /**
     * Recalculate a student's overall fee account summary for a specific Academic Year & Term
     * Enforces exact rules:
     * - FULLY PAID: confirmed payments (+ adjustments) >= total due
     * - PARTIALLY PAID: >= 1 confirmed payment, outstanding balance > 0
     * - NOT PAID: 0 confirmed payments on active applicable fees
     * - OVERDUE: has_overdue = 1 if any active obligation has balance > 0 past deadline
     */
    public static function recalculateStudentSummary(int $studentId, int $yearId, int $termId): array
    {
        $obligations = Database::fetchAll("
            SELECT sfo.*
            FROM student_fee_obligations sfo
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            WHERE sfo.student_id = ?
              AND sfo.academic_year_id = ?
              AND sfo.term_id = ?
              AND sfo.is_active = 1
              AND fd.status = 'Active'
        ", [$studentId, $yearId, $termId]);

        $academicDue = '0.00';
        $additionalDue = '0.00';
        $totalDue = '0.00';
        $totalPaid = '0.00';
        $totalAdj = '0.00';
        $totalOutstanding = '0.00';
        $overdueBalance = '0.00';
        $hasOverdue = 0;
        $nextDueDate = null;
        $today = date('Y-m-d');

        foreach ($obligations as $o) {
            $assigned = Money::normalize($o['assigned_amount']);
            $paid = Money::normalize($o['paid_amount']);
            $adj = Money::normalize($o['adjustment_amount']);
            $bal = Money::normalize($o['balance']);

            if ($o['fee_scope'] === 'Additional') {
                $additionalDue = Money::add($additionalDue, $assigned);
            } else {
                $academicDue = Money::add($academicDue, $assigned);
            }

            $totalDue = Money::add($totalDue, $assigned);
            $totalPaid = Money::add($totalPaid, $paid);
            $totalAdj = Money::add($totalAdj, $adj);
            $totalOutstanding = Money::add($totalOutstanding, $bal);

            if (Money::compare($bal, '0.00') > 0) {
                if (!empty($o['deadline']) && $o['deadline'] < $today) {
                    $hasOverdue = 1;
                    $overdueBalance = Money::add($overdueBalance, $bal);
                }
                if ($nextDueDate === null || (!empty($o['due_date']) && $o['due_date'] < $nextDueDate)) {
                    $nextDueDate = $o['due_date'];
                }
            }
        }

        // Confirmed transactions count/last payment date & refunds
        $txAgg = Database::fetchOne("
            SELECT MAX(paid_at) as last_paid,
                   COALESCE(SUM(refunded_amount), 0.00) as total_refunded
            FROM payment_transactions
            WHERE student_id = ?
              AND academic_year_id = ?
              AND term_id = ?
              AND payment_status IN ('Successful', 'Refunded', 'Partially Refunded')
              AND verification_status = 'Verified'
        ", [$studentId, $yearId, $termId]);

        $totalRefunded = Money::normalize($txAgg['total_refunded'] ?? '0.00');
        $lastPaymentAt = $txAgg['last_paid'] ?? null;

        if (count($obligations) === 0) {
            $paymentStatus = 'No Fees Assigned';
        } elseif (Money::compare($totalOutstanding, '0.00') <= 0) {
            $paymentStatus = 'Fully Paid';
        } elseif (Money::compare($totalPaid, '0.00') > 0) {
            $paymentStatus = 'Partially Paid';
        } else {
            $paymentStatus = 'Not Paid';
        }

        Database::query("
            INSERT INTO student_fee_account_summaries (
                student_id, academic_year_id, term_id,
                total_academic_due, total_additional_due, total_due,
                total_confirmed_paid, total_adjustments, total_refunded,
                outstanding_balance, overdue_balance, payment_status,
                has_overdue, next_due_date, last_payment_at, recalculated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE
                total_academic_due = VALUES(total_academic_due),
                total_additional_due = VALUES(total_additional_due),
                total_due = VALUES(total_due),
                total_confirmed_paid = VALUES(total_confirmed_paid),
                total_adjustments = VALUES(total_adjustments),
                total_refunded = VALUES(total_refunded),
                outstanding_balance = VALUES(outstanding_balance),
                overdue_balance = VALUES(overdue_balance),
                payment_status = VALUES(payment_status),
                has_overdue = VALUES(has_overdue),
                next_due_date = VALUES(next_due_date),
                last_payment_at = VALUES(last_payment_at),
                recalculated_at = NOW()
        ", [
            $studentId, $yearId, $termId,
            $academicDue, $additionalDue, $totalDue,
            $totalPaid, $totalAdj, $totalRefunded,
            $totalOutstanding, $overdueBalance, $paymentStatus,
            $hasOverdue, $nextDueDate, $lastPaymentAt
        ]);

        return Database::fetchOne("
            SELECT * FROM student_fee_account_summaries
            WHERE student_id = ? AND academic_year_id = ? AND term_id = ?
        ", [$studentId, $yearId, $termId]) ?: [];
    }

    /**
     * Recalculate summaries for all students in a given Academic Year & Term
     */
    public static function recalculateAllForYearTerm(int $yearId, int $termId): void
    {
        $students = Database::fetchAll("SELECT id FROM students");
        foreach ($students as $st) {
            // First refresh obligation overdue flags
            $obls = Database::fetchAll("
                SELECT id FROM student_fee_obligations
                WHERE student_id = ? AND academic_year_id = ? AND term_id = ? AND is_active = 1
            ", [(int)$st['id'], $yearId, $termId]);
            foreach ($obls as $o) {
                self::recalculateObligation((int)$o['id']);
            }
            self::recalculateStudentSummary((int)$st['id'], $yearId, $termId);
        }
    }

    /**
     * Admin Finance Overview Dashboard Statistics (14 KPIs + Charts + Recent Activity)
     */
    public static function getDashboardStatistics(array $filters = []): array
    {
        $yearId = !empty($filters['academic_year_id']) ? (int)$filters['academic_year_id'] : null;
        $termId = !empty($filters['term_id']) ? (int)$filters['term_id'] : null;
        $deptId = !empty($filters['department_id']) ? (int)$filters['department_id'] : null;
        $classId = !empty($filters['class_id']) ? (int)$filters['class_id'] : null;

        // Ensure current year/term summaries are fresh if both specified
        if ($yearId && $termId) {
            $staleCount = (int)Database::fetchColumn("
                SELECT COUNT(*) FROM students s
                WHERE NOT EXISTS (
                    SELECT 1 FROM student_fee_account_summaries sfas
                    WHERE sfas.student_id = s.id AND sfas.academic_year_id = ? AND sfas.term_id = ?
                )
            ", [$yearId, $termId]);
            if ($staleCount > 0) {
                self::recalculateAllForYearTerm($yearId, $termId);
            }
        }

        $studentWhere = ['s.status = "Active"'];
        $studentParams = [];
        if ($deptId) {
            $studentWhere[] = 's.department_id = ?';
            $studentParams[] = $deptId;
        }
        if ($classId) {
            $studentWhere[] = 's.current_class_id = ?';
            $studentParams[] = $classId;
        }
        $studentWhereSql = implode(' AND ', $studentWhere);

        // 1. Total students in the application (matching dept/class filter)
        $totalStudents = (int)Database::fetchColumn("SELECT COUNT(*) FROM students s WHERE {$studentWhereSql}", $studentParams);

        // Student payment status counts from student_fee_account_summaries
        $sumWhere = ['s.status = "Active"'];
        $sumParams = [];
        if ($yearId) {
            $sumWhere[] = 'sfas.academic_year_id = ?';
            $sumParams[] = $yearId;
        }
        if ($termId) {
            $sumWhere[] = 'sfas.term_id = ?';
            $sumParams[] = $termId;
        }
        if ($deptId) {
            $sumWhere[] = 's.department_id = ?';
            $sumParams[] = $deptId;
        }
        if ($classId) {
            $sumWhere[] = 's.current_class_id = ?';
            $sumParams[] = $classId;
        }
        $sumWhereSql = implode(' AND ', $sumWhere);

        $agg = Database::fetchOne("
            SELECT
                COALESCE(SUM(sfas.total_due), 0.00) as total_expected,
                COALESCE(SUM(sfas.total_confirmed_paid), 0.00) as total_confirmed,
                COALESCE(SUM(sfas.outstanding_balance), 0.00) as total_outstanding,
                COALESCE(SUM(sfas.total_additional_due), 0.00) as total_additional,
                COALESCE(SUM(sfas.total_refunded), 0.00) as total_refunds_summary,
                SUM(CASE WHEN sfas.payment_status = 'Fully Paid' THEN 1 ELSE 0 END) as fully_paid_students,
                SUM(CASE WHEN sfas.payment_status = 'Partially Paid' THEN 1 ELSE 0 END) as partially_paid_students,
                SUM(CASE WHEN sfas.payment_status = 'Not Paid' THEN 1 ELSE 0 END) as not_paid_students,
                SUM(CASE WHEN sfas.has_overdue = 1 AND sfas.outstanding_balance > 0 THEN 1 ELSE 0 END) as overdue_students
            FROM student_fee_account_summaries sfas
            JOIN students s ON s.id = sfas.student_id
            WHERE {$sumWhereSql}
        ", $sumParams);

        // Transaction-level time stats (Today, This Month, Pending Verification, Failed, Refunds)
        $txWhere = ['1=1'];
        $txParams = [];
        if ($yearId) {
            $txWhere[] = 'pt.academic_year_id = ?';
            $txParams[] = $yearId;
        }
        if ($termId) {
            $txWhere[] = 'pt.term_id = ?';
            $txParams[] = $termId;
        }
        if ($deptId) {
            $txWhere[] = 's.department_id = ?';
            $txParams[] = $deptId;
        }
        if ($classId) {
            $txWhere[] = 's.current_class_id = ?';
            $txParams[] = $classId;
        }
        $txWhereSql = implode(' AND ', $txWhere);

        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');

        $receivedToday = Money::normalize(Database::fetchColumn("
            SELECT COALESCE(SUM(pt.amount), 0.00)
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            WHERE {$txWhereSql}
              AND pt.payment_status IN ('Successful','Partially Refunded')
              AND pt.verification_status = 'Verified'
              AND pt.payment_date = ?
        ", array_merge($txParams, [$today])));

        $receivedThisMonth = Money::normalize(Database::fetchColumn("
            SELECT COALESCE(SUM(pt.amount), 0.00)
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            WHERE {$txWhereSql}
              AND pt.payment_status IN ('Successful','Partially Refunded')
              AND pt.verification_status = 'Verified'
              AND pt.payment_date >= ?
        ", array_merge($txParams, [$monthStart])));

        $failedRow = Database::fetchOne("
            SELECT COUNT(*) as cnt, COALESCE(SUM(pt.amount), 0.00) as total_amt
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            WHERE {$txWhereSql} AND pt.payment_status = 'Failed'
        ", $txParams);

        // Pending Verification from offline_payment_submissions + pending Paystack if any
        $pendWhere = ["ops.status IN ('Pending Verification', 'More Information Requested')"];
        $pendParams = [];
        if ($yearId) {
            $pendWhere[] = 'ops.academic_year_id = ?';
            $pendParams[] = $yearId;
        }
        if ($termId) {
            $pendWhere[] = 'ops.term_id = ?';
            $pendParams[] = $termId;
        }
        if ($deptId) {
            $pendWhere[] = 's.department_id = ?';
            $pendParams[] = $deptId;
        }
        if ($classId) {
            $pendWhere[] = 's.current_class_id = ?';
            $pendParams[] = $classId;
        }
        $pendRow = Database::fetchOne("
            SELECT COUNT(*) as cnt, COALESCE(SUM(ops.amount_submitted), 0.00) as total_amt
            FROM offline_payment_submissions ops
            JOIN students s ON s.id = ops.student_id
            WHERE " . implode(' AND ', $pendWhere) . "
        ", $pendParams);

        // Total Refunds from completed fee_refunds
        $refWhere = ["fr.status = 'Completed'"];
        $refParams = [];
        if ($yearId) { $refWhere[] = 'fr.academic_year_id = ?'; $refParams[] = $yearId; }
        if ($termId) { $refWhere[] = 'fr.term_id = ?'; $refParams[] = $termId; }
        if ($deptId) { $refWhere[] = 's.department_id = ?'; $refParams[] = $deptId; }
        if ($classId) { $refWhere[] = 's.current_class_id = ?'; $refParams[] = $classId; }
        $refundTotal = Money::normalize(Database::fetchColumn("
            SELECT COALESCE(SUM(fr.amount), 0.00)
            FROM fee_refunds fr
            JOIN students s ON s.id = fr.student_id
            WHERE " . implode(' AND ', $refWhere) . "
        ", $refParams));

        $totalExpected = Money::normalize($agg['total_expected'] ?? '0.00');
        $totalConfirmed = Money::normalize($agg['total_confirmed'] ?? '0.00');
        $totalOutstanding = Money::normalize($agg['total_outstanding'] ?? '0.00');
        $totalAdditional = Money::normalize($agg['total_additional'] ?? '0.00');

        // Charts: Collected by Term, Collected by Year, Payments by Method
        $byTerm = Database::fetchAll("
            SELECT t.id, t.name as term_name, y.name as year_name,
                   COALESCE(SUM(CASE WHEN pt.payment_status IN ('Successful','Partially Refunded') AND pt.verification_status = 'Verified' THEN pt.amount ELSE 0 END), 0.00) as collected
            FROM academic_terms t
            JOIN academic_years y ON y.id = t.academic_year_id
            LEFT JOIN payment_transactions pt ON pt.term_id = t.id
            GROUP BY t.id
            ORDER BY y.start_date ASC, t.term_number ASC
        ");

        $byYear = Database::fetchAll("
            SELECT y.id, y.name as year_name,
                   COALESCE(SUM(CASE WHEN pt.payment_status IN ('Successful','Partially Refunded') AND pt.verification_status = 'Verified' THEN pt.amount ELSE 0 END), 0.00) as collected
            FROM academic_years y
            LEFT JOIN payment_transactions pt ON pt.academic_year_id = y.id
            GROUP BY y.id
            ORDER BY y.start_date ASC
        ");

        $byMethod = Database::fetchAll("
            SELECT pt.payment_method,
                   COUNT(*) as tx_count,
                   COALESCE(SUM(pt.amount), 0.00) as total_amount
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            WHERE {$txWhereSql}
              AND pt.payment_status IN ('Successful','Partially Refunded')
              AND pt.verification_status = 'Verified'
            GROUP BY pt.payment_method
        ", $txParams);

        $recentTransactions = Database::fetchAll("
            SELECT pt.*, s.student_id as student_code, s.first_name, s.last_name,
                   c.name as class_name, c.nickname as class_nickname,
                   fd.fee_name
            FROM payment_transactions pt
            JOIN students s ON s.id = pt.student_id
            JOIN classes c ON c.id = s.current_class_id
            LEFT JOIN fee_definitions fd ON fd.id = pt.fee_definition_id
            WHERE {$txWhereSql}
            ORDER BY pt.created_at DESC, pt.id DESC
            LIMIT 10
        ", $txParams);

        $recentActivities = FinancialAuditLog::recent(10);

        return [
            // Student stats
            'total_students'          => $totalStudents,
            'fully_paid_students'     => (int)($agg['fully_paid_students'] ?? 0),
            'partially_paid_students' => (int)($agg['partially_paid_students'] ?? 0),
            'not_paid_students'       => (int)($agg['not_paid_students'] ?? 0),
            'overdue_students'        => (int)($agg['overdue_students'] ?? 0),
            // Financial stats
            'total_fees_expected'     => $totalExpected,
            'total_confirmed_received'=> $totalConfirmed,
            'total_outstanding'       => $totalOutstanding,
            'received_today'          => $receivedToday,
            'received_this_month'     => $receivedThisMonth,
            'pending_verification_count'  => (int)($pendRow['cnt'] ?? 0),
            'pending_verification_amount' => Money::normalize($pendRow['total_amt'] ?? '0.00'),
            'failed_payments_count'   => (int)($failedRow['cnt'] ?? 0),
            'failed_payments_amount'  => Money::normalize($failedRow['total_amt'] ?? '0.00'),
            'total_additional_fees'   => $totalAdditional,
            'total_refunds'           => $refundTotal,
            'collection_percentage'   => Money::percentage($totalConfirmed, $totalExpected),
            // Charts & lists
            'by_term'                 => $byTerm,
            'by_year'                 => $byYear,
            'by_method'               => $byMethod,
            'recent_transactions'     => $recentTransactions,
            'recent_activities'       => $recentActivities,
        ];
    }

    /**
     * Paginated, searchable Student Fee Accounts table
     */
    public static function getStudentAccounts(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        $yearId = !empty($filters['academic_year_id']) ? (int)$filters['academic_year_id'] : 1;
        $termId = !empty($filters['term_id']) ? (int)$filters['term_id'] : 1;

        // Ensure summaries exist for active students
        $missing = Database::fetchAll("
            SELECT s.id FROM students s
            WHERE NOT EXISTS (
                SELECT 1 FROM student_fee_account_summaries sfas
                WHERE sfas.student_id = s.id AND sfas.academic_year_id = ? AND sfas.term_id = ?
            )
        ", [$yearId, $termId]);
        foreach ($missing as $m) {
            self::recalculateStudentSummary((int)$m['id'], $yearId, $termId);
        }

        $where = ['1=1'];
        $params = [$yearId, $termId];

        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $where[] = "(s.student_id LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? OR CONCAT(s.first_name, ' ', s.last_name) LIKE ? OR c.name LIKE ? OR d.name LIKE ? OR EXISTS (
                SELECT 1 FROM student_parents sp2
                JOIN parents p2 ON p2.id = sp2.parent_id
                JOIN users u2 ON u2.id = p2.user_id
                WHERE sp2.student_id = s.id AND (u2.first_name LIKE ? OR u2.last_name LIKE ? OR CONCAT(u2.first_name, ' ', u2.last_name) LIKE ?)
            ))";
            array_push($params, $q, $q, $q, $q, $q, $q, $q, $q, $q);
        }
        if (!empty($filters['department_id'])) {
            $where[] = 's.department_id = ?';
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['class_id'])) {
            $where[] = 's.current_class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['payment_status'])) {
            if ($filters['payment_status'] === 'Overdue') {
                $where[] = 'sfas.has_overdue = 1 AND sfas.outstanding_balance > 0';
            } else {
                $where[] = 'sfas.payment_status = ?';
                $params[] = $filters['payment_status'];
            }
        }

        $whereSql = implode(' AND ', $where);
        $total = (int)Database::fetchColumn("
            SELECT COUNT(*)
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            LEFT JOIN student_fee_account_summaries sfas
                ON sfas.student_id = s.id AND sfas.academic_year_id = ? AND sfas.term_id = ?
            WHERE {$whereSql}
        ", $params);

        $offset = max(0, ($page - 1) * $perPage);
        $rows = Database::fetchAll("
            SELECT s.id, s.student_id as student_code, s.first_name, s.last_name, s.status as student_status,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   y.name as year_name, t.name as term_name,
                   COALESCE(sfas.total_academic_due, 0.00) as total_academic_due,
                   COALESCE(sfas.total_additional_due, 0.00) as total_additional_due,
                   COALESCE(sfas.total_due, 0.00) as total_due,
                   COALESCE(sfas.total_confirmed_paid, 0.00) as total_confirmed_paid,
                   COALESCE(sfas.outstanding_balance, 0.00) as outstanding_balance,
                   COALESCE(sfas.overdue_balance, 0.00) as overdue_balance,
                   COALESCE(sfas.payment_status, 'No Fees Assigned') as payment_status,
                   COALESCE(sfas.has_overdue, 0) as has_overdue,
                   (
                       SELECT CONCAT(u.first_name, ' ', u.last_name)
                       FROM student_parents sp
                       JOIN parents p ON p.id = sp.parent_id
                       JOIN users u ON u.id = p.user_id
                       WHERE sp.student_id = s.id
                       ORDER BY sp.is_primary DESC LIMIT 1
                   ) as parent_name
            FROM students s
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            LEFT JOIN student_fee_account_summaries sfas
                ON sfas.student_id = s.id AND sfas.academic_year_id = ? AND sfas.term_id = ?
            LEFT JOIN academic_years y ON y.id = ?
            LEFT JOIN academic_terms t ON t.id = ?
            WHERE {$whereSql}
            ORDER BY s.first_name ASC, s.last_name ASC
            LIMIT {$perPage} OFFSET {$offset}
        ", array_merge([$yearId, $termId, $yearId, $termId], array_slice($params, 2)));

        return [
            'rows'        => $rows,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    /**
     * Full single-student account breakdown (A-H sections for Admin & Parent)
     */
    public static function getStudentAccountDetail(int $studentId, ?int $yearId = null, ?int $termId = null): ?array
    {
        $student = Student::find($studentId);
        if (!$student) {
            return null;
        }

        if ($yearId === null) {
            $cy = AcademicYear::getCurrentYear();
            $yearId = $cy ? (int)$cy['id'] : 1;
        }
        if ($termId === null) {
            $ct = AcademicYear::getCurrentTerm();
            $termId = $ct ? (int)$ct['id'] : 1;
        }

        $summary = self::recalculateStudentSummary($studentId, $yearId, $termId);

        $obligations = Database::fetchAll("
            SELECT sfo.*,
                   fd.fee_code, fd.fee_name, fd.description as fee_description, fd.fee_category,
                   fd.payment_type, fd.allow_partial_payment, fd.is_instalment_enabled, fd.status as fee_status,
                   y.name as year_name, t.name as term_name
            FROM student_fee_obligations sfo
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            JOIN academic_years y ON y.id = sfo.academic_year_id
            JOIN academic_terms t ON t.id = sfo.term_id
            WHERE sfo.student_id = ?
              AND sfo.academic_year_id = ?
              AND sfo.term_id = ?
              AND sfo.is_active = 1
              AND fd.status = 'Active'
            ORDER BY sfo.fee_scope ASC, sfo.due_date ASC, sfo.id ASC
        ", [$studentId, $yearId, $termId]);

        $academicFees = array_values(array_filter($obligations, fn($o) => $o['fee_scope'] === 'Academic'));
        $additionalFees = array_values(array_filter($obligations, fn($o) => $o['fee_scope'] === 'Additional'));

        // All obligations across all years/terms for assignment history
        $assignmentHistory = Database::fetchAll("
            SELECT sfo.*,
                   fd.fee_code, fd.fee_name, fd.fee_category, fd.status as fee_status,
                   y.name as year_name, t.name as term_name,
                   c.name as assigned_class_name, c.nickname as assigned_class_nickname
            FROM student_fee_obligations sfo
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            JOIN academic_years y ON y.id = sfo.academic_year_id
            JOIN academic_terms t ON t.id = sfo.term_id
            LEFT JOIN classes c ON c.id = sfo.class_id_at_assignment
            WHERE sfo.student_id = ?
            ORDER BY y.start_date DESC, t.term_number DESC, sfo.assigned_at DESC
        ", [$studentId]);

        $transactions = Database::fetchAll("
            SELECT pt.*,
                   fd.fee_name, fd.fee_code, fd.fee_scope,
                   y.name as year_name, t.name as term_name,
                   u.first_name as verifier_first, u.last_name as verifier_last
            FROM payment_transactions pt
            LEFT JOIN fee_definitions fd ON fd.id = pt.fee_definition_id
            JOIN academic_years y ON y.id = pt.academic_year_id
            JOIN academic_terms t ON t.id = pt.term_id
            LEFT JOIN users u ON u.id = pt.verified_by
            WHERE pt.student_id = ?
            ORDER BY pt.created_at DESC, pt.id DESC
        ", [$studentId]);

        $confirmedPayments = array_values(array_filter(
            $transactions,
            fn($tx) => in_array($tx['payment_status'], ['Successful', 'Partially Refunded', 'Refunded'], true)
                && $tx['verification_status'] === 'Verified'
        ));

        $pendingSubmissions = Database::fetchAll("
            SELECT ops.*,
                   fd.fee_name, fd.fee_code,
                   u.first_name as reviewer_first, u.last_name as reviewer_last
            FROM offline_payment_submissions ops
            JOIN student_fee_obligations sfo ON sfo.id = ops.student_fee_obligation_id
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            LEFT JOIN users u ON u.id = ops.reviewed_by
            WHERE ops.student_id = ?
            ORDER BY ops.created_at DESC
        ", [$studentId]);

        $instalments = FeeInstalment::getScheduleForStudent($studentId, $yearId, $termId);

        $refunds = Database::fetchAll("
            SELECT fr.*, pt.transaction_ref, pt.receipt_number, u.first_name as proc_first, u.last_name as proc_last
            FROM fee_refunds fr
            JOIN payment_transactions pt ON pt.id = fr.payment_transaction_id
            JOIN users u ON u.id = fr.processed_by
            WHERE fr.student_id = ?
            ORDER BY fr.created_at DESC
        ", [$studentId]);

        $adjustments = Database::fetchAll("
            SELECT fa.*, u.first_name as auth_first, u.last_name as auth_last
            FROM financial_adjustments fa
            JOIN users u ON u.id = fa.authorised_by
            WHERE fa.student_id = ?
            ORDER BY fa.created_at DESC
        ", [$studentId]);

        return [
            'student'            => $student,
            'academic_year_id'   => $yearId,
            'term_id'            => $termId,
            'summary'            => $summary,
            'obligations'        => $obligations,
            'academic_fees'      => $academicFees,
            'additional_fees'    => $additionalFees,
            'confirmed_payments' => $confirmedPayments,
            'pending_submissions'=> $pendingSubmissions,
            'transactions'       => $transactions,
            'assignment_history' => $assignmentHistory,
            'instalments'        => $instalments,
            'refunds'            => $refunds,
            'adjustments'        => $adjustments,
        ];
    }
}
