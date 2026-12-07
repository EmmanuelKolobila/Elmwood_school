<?php
/**
 * Fee Definition Model (Academic Fees & Additional Fees)
 * Handles creation, editing (with finalisation guard), activation, assignment, and archiving
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;

class FeeDefinition
{
    public const ACADEMIC_CATEGORIES = [
        'Tuition Fees',
        'Admission Fees',
        'Development Fees',
        'ICT Fees',
        'Feeding Fees',
        'Transport Fees',
        'Other School Fees',
    ];

    public const ADDITIONAL_CATEGORIES = [
        'Examination Fees',
        'Sports Fees',
        'Excursion Fees',
        'Textbook Fees',
        'Uniform Fees',
        'Graduation Fees',
        'Special Activity Fees',
        'Other Approved Charges',
    ];

    public static function generateCode(string $scope = 'Academic'): string
    {
        $prefix = $scope === 'Additional' ? 'EIS-AD-' . date('Y') . '-' : 'EIS-AF-' . date('Y') . '-';
        $last = Database::fetchColumn(
            "SELECT fee_code FROM fee_definitions WHERE fee_code LIKE ? ORDER BY id DESC LIMIT 1",
            [$prefix . '%']
        );
        $next = 1;
        if ($last && preg_match('/-(\d+)$/', (string)$last, $m)) {
            $next = (int)$m[1] + 1;
        }
        do {
            $candidate = sprintf('%s%04d', $prefix, $next);
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM fee_definitions WHERE fee_code = ?", [$candidate]);
            if ($exists === 0) {
                return $candidate;
            }
            $next++;
        } while (true);
    }

    public static function all(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['fee_scope'])) {
            $where[] = 'fd.fee_scope = ?';
            $params[] = $filters['fee_scope'];
        }
        if (!empty($filters['academic_year_id'])) {
            $where[] = 'fd.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 'fd.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = 'fd.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['department_id'])) {
            $where[] = 'fd.department_id = ?';
            $params[] = (int)$filters['department_id'];
        }
        if (!empty($filters['class_id'])) {
            $where[] = 'fd.class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['search'])) {
            $q = '%' . trim($filters['search']) . '%';
            $where[] = '(fd.fee_name LIKE ? OR fd.fee_code LIKE ? OR fd.fee_category LIKE ?)';
            array_push($params, $q, $q, $q);
        }

        $whereSql = implode(' AND ', $where);
        return Database::fetchAll("
            SELECT fd.*,
                   y.name as year_name, t.name as term_name,
                   d.name as department_name, c.name as class_name, c.nickname as class_nickname,
                   (SELECT COUNT(*) FROM student_fee_obligations sfo WHERE sfo.fee_definition_id = fd.id AND sfo.is_active = 1) as assigned_count,
                   (SELECT COALESCE(SUM(sfo.assigned_amount), 0.00) FROM student_fee_obligations sfo WHERE sfo.fee_definition_id = fd.id AND sfo.is_active = 1) as total_expected,
                   (SELECT COALESCE(SUM(sfo.paid_amount), 0.00) FROM student_fee_obligations sfo WHERE sfo.fee_definition_id = fd.id AND sfo.is_active = 1) as total_collected,
                   (SELECT COALESCE(SUM(sfo.balance), 0.00) FROM student_fee_obligations sfo WHERE sfo.fee_definition_id = fd.id AND sfo.is_active = 1) as total_outstanding
            FROM fee_definitions fd
            JOIN academic_years y ON y.id = fd.academic_year_id
            JOIN academic_terms t ON t.id = fd.term_id
            LEFT JOIN departments d ON d.id = fd.department_id
            LEFT JOIN classes c ON c.id = fd.class_id
            WHERE {$whereSql}
            ORDER BY fd.created_at DESC, fd.id DESC
        ", $params);
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT fd.*,
                   y.name as year_name, t.name as term_name,
                   d.name as department_name, c.name as class_name, c.nickname as class_nickname
            FROM fee_definitions fd
            JOIN academic_years y ON y.id = fd.academic_year_id
            JOIN academic_terms t ON t.id = fd.term_id
            LEFT JOIN departments d ON d.id = fd.department_id
            LEFT JOIN classes c ON c.id = fd.class_id
            WHERE fd.id = ?
        ", [$id]);
    }

    public static function create(array $data, int $userId): int
    {
        $scope = ($data['fee_scope'] ?? 'Academic') === 'Additional' ? 'Additional' : 'Academic';
        $code = self::generateCode($scope);
        $amount = Money::normalize($data['amount'] ?? '0');
        $dueDate = $data['payment_due_date'] ?? date('Y-m-d', strtotime('+14 days'));
        $deadline = !empty($data['payment_deadline']) ? $data['payment_deadline'] : $dueDate;
        $status = in_array($data['status'] ?? 'Draft', ['Draft', 'Active', 'Inactive', 'Archived'], true)
            ? $data['status'] : 'Draft';

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            Database::query("
                INSERT INTO fee_definitions (
                    fee_code, fee_scope, fee_name, description,
                    academic_year_id, term_id, department_id, class_id, target_scope,
                    fee_category, amount, payment_due_date, payment_deadline, payment_type,
                    allow_partial_payment, is_instalment_enabled, status, created_by, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ", [
                $code,
                $scope,
                trim($data['fee_name']),
                trim($data['description'] ?? ''),
                (int)$data['academic_year_id'],
                (int)$data['term_id'],
                !empty($data['department_id']) ? (int)$data['department_id'] : null,
                !empty($data['class_id']) ? (int)$data['class_id'] : null,
                $data['target_scope'] ?? 'All Students',
                trim($data['fee_category']),
                $amount,
                $dueDate,
                $deadline,
                $data['payment_type'] ?? 'Termly',
                !empty($data['allow_partial_payment']) ? 1 : 0,
                !empty($data['is_instalment_enabled']) ? 1 : 0,
                'Draft', // Activated explicitly via activateAndAssign if status=Active
                $userId,
            ]);

            $feeId = (int)Database::lastInsertId();

            FinancialAuditLog::record(
                $userId,
                Auth::primaryRole(),
                'fee_created',
                'fee_definition',
                (string)$feeId,
                null,
                null,
                ['fee_code' => $code, 'fee_name' => trim($data['fee_name']), 'scope' => $scope, 'amount' => $amount]
            );

            if ($status === 'Active') {
                $selectedStudents = array_map('intval', $data['selected_student_ids'] ?? []);
                if (!empty($data['individual_student_id'])) {
                    $selectedStudents[] = (int)$data['individual_student_id'];
                }
                self::activateAndAssign($feeId, $userId, $selectedStudents, !empty($data['notify_parents']));
            }

            if ($startedTx) {
                $db->commit();
            }
            return $feeId;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Update a fee definition that has NOT been financially finalised
     */
    public static function update(int $id, array $data, int $userId): bool
    {
        $existing = self::find($id);
        if (!$existing) {
            throw new \InvalidArgumentException('Fee definition not found.');
        }
        if ((int)$existing['is_financially_finalised'] === 1) {
            throw new \RuntimeException('This fee has confirmed payments or allocations and is financially finalised. Historical amounts cannot be silently altered.');
        }

        $amount = Money::normalize($data['amount'] ?? $existing['amount']);
        $dueDate = $data['payment_due_date'] ?? $existing['payment_due_date'];
        $deadline = !empty($data['payment_deadline']) ? $data['payment_deadline'] : $dueDate;

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            Database::query("
                UPDATE fee_definitions SET
                    fee_name = ?, description = ?, academic_year_id = ?, term_id = ?,
                    department_id = ?, class_id = ?, target_scope = ?, fee_category = ?,
                    amount = ?, payment_due_date = ?, payment_deadline = ?, payment_type = ?,
                    allow_partial_payment = ?, is_instalment_enabled = ?, updated_by = ?, updated_at = NOW()
                WHERE id = ?
            ", [
                trim($data['fee_name']),
                trim($data['description'] ?? ''),
                (int)$data['academic_year_id'],
                (int)$data['term_id'],
                !empty($data['department_id']) ? (int)$data['department_id'] : null,
                !empty($data['class_id']) ? (int)$data['class_id'] : null,
                $data['target_scope'] ?? $existing['target_scope'],
                trim($data['fee_category']),
                $amount,
                $dueDate,
                $deadline,
                $data['payment_type'] ?? $existing['payment_type'],
                !empty($data['allow_partial_payment']) ? 1 : 0,
                !empty($data['is_instalment_enabled']) ? 1 : 0,
                $userId,
                $id,
            ]);

            // Update any unpaid obligations if fee is still unfinalised
            $obls = Database::fetchAll("SELECT id, student_id, academic_year_id, term_id FROM student_fee_obligations WHERE fee_definition_id = ? AND paid_amount = 0.00", [$id]);
            foreach ($obls as $o) {
                Database::query("
                    UPDATE student_fee_obligations
                    SET assigned_amount = ?, balance = ?, due_date = ?, deadline = ?, updated_at = NOW()
                    WHERE id = ?
                ", [$amount, $amount, $dueDate, $deadline, (int)$o['id']]);
                FinanceAccount::recalculateObligation((int)$o['id']);
                FinanceAccount::recalculateStudentSummary((int)$o['student_id'], (int)$o['academic_year_id'], (int)$o['term_id']);
            }

            FinancialAuditLog::record(
                $userId,
                Auth::primaryRole(),
                'fee_modified',
                'fee_definition',
                (string)$id,
                null,
                ['fee_name' => $existing['fee_name'], 'amount' => $existing['amount'], 'deadline' => $existing['payment_deadline']],
                ['fee_name' => trim($data['fee_name']), 'amount' => $amount, 'deadline' => $deadline]
            );

            if ($startedTx) {
                $db->commit();
            }
            return true;
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Activate fee and assign obligations to applicable students (preventing duplicates)
     * Automatically recalculates student payment statuses and notifies affected parents
     */
    public static function activateAndAssign(int $feeId, int $userId, array $explicitStudentIds = [], bool $notifyParents = true): int
    {
        $fee = self::find($feeId);
        if (!$fee) {
            throw new \InvalidArgumentException('Fee definition not found.');
        }

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            Database::query("
                UPDATE fee_definitions
                SET status = 'Active', activated_at = COALESCE(activated_at, NOW()), updated_by = ?, updated_at = NOW()
                WHERE id = ?
            ", [$userId, $feeId]);

            // Resolve target students
            $targetScope = $fee['target_scope'];
            $students = [];

            if (!empty($explicitStudentIds)) {
                $ids = array_values(array_unique(array_filter(array_map('intval', $explicitStudentIds), fn($v) => $v > 0)));
                if (!empty($ids)) {
                    $ph = implode(',', array_fill(0, count($ids), '?'));
                    $students = Database::fetchAll("SELECT * FROM students WHERE id IN ({$ph}) AND status = 'Active'", $ids);
                }
            } else {
                $sql = "SELECT * FROM students WHERE status = 'Active'";
                $params = [];
                if ($targetScope === 'Department' && !empty($fee['department_id'])) {
                    $sql .= " AND department_id = ?";
                    $params[] = (int)$fee['department_id'];
                } elseif ($targetScope === 'Class' && !empty($fee['class_id'])) {
                    $sql .= " AND current_class_id = ?";
                    $params[] = (int)$fee['class_id'];
                } elseif ($targetScope === 'Selected Students' || $targetScope === 'Individual') {
                    // Check if obligations already exist (e.g. re-activating); otherwise none until students picked
                    $students = [];
                }
                if (!in_array($targetScope, ['Selected Students', 'Individual'], true)) {
                    $students = Database::fetchAll($sql, $params);
                }
            }

            // Re-enable any previously deactivated obligations for this fee
            Database::query("UPDATE student_fee_obligations SET is_active = 1 WHERE fee_definition_id = ?", [$feeId]);

            $newlyAssignedStudentIds = [];
            $affectedStudentIds = [];

            $insertStmt = $db->prepare("
                INSERT IGNORE INTO student_fee_obligations (
                    student_id, fee_definition_id, academic_year_id, term_id,
                    class_id_at_assignment, department_id_at_assignment, fee_scope,
                    assigned_amount, paid_amount, adjustment_amount, balance,
                    due_date, deadline, status, is_active, assigned_by, assigned_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0.00, 0.00, ?, ?, ?, ?, 1, ?, NOW())
            ");

            $today = date('Y-m-d');
            $initStatus = ($fee['payment_deadline'] < $today) ? 'Overdue' : 'Not Paid';

            foreach ($students as $st) {
                $sId = (int)$st['id'];
                $insertStmt->execute([
                    $sId,
                    $feeId,
                    (int)$fee['academic_year_id'],
                    (int)$fee['term_id'],
                    (int)$st['current_class_id'],
                    (int)$st['department_id'],
                    $fee['fee_scope'],
                    $fee['amount'],
                    $fee['amount'],
                    $fee['payment_due_date'],
                    $fee['payment_deadline'],
                    $initStatus,
                    $userId,
                ]);
                if ($insertStmt->rowCount() > 0) {
                    $newlyAssignedStudentIds[] = $sId;
                }
                $affectedStudentIds[] = $sId;
            }

            // Also include any pre-existing obligations for this fee so statuses are recalculated
            $existingObls = Database::fetchAll("SELECT id, student_id FROM student_fee_obligations WHERE fee_definition_id = ?", [$feeId]);
            foreach ($existingObls as $eo) {
                FinanceAccount::recalculateObligation((int)$eo['id']);
                $affectedStudentIds[] = (int)$eo['student_id'];
            }

            $affectedStudentIds = array_values(array_unique($affectedStudentIds));
            foreach ($affectedStudentIds as $sId) {
                FinanceAccount::recalculateStudentSummary($sId, (int)$fee['academic_year_id'], (int)$fee['term_id']);
            }

            // Notify parents of newly assigned students (prevents duplicate notifications)
            if ($notifyParents && !empty($newlyAssignedStudentIds)) {
                $category = $fee['fee_scope'] === 'Additional'
                    ? ($fee['fee_category'] === 'Examination Fees' ? 'Examination Fee' : 'New Additional Fee')
                    : 'New Academic Fee';

                FinanceNotice::sendForStudents([
                    'notice_category'  => $category,
                    'title'            => 'New Fee Assigned: ' . $fee['fee_name'],
                    'message'          => sprintf(
                        '%s (%s) of %s has been assigned for %s (%s). Payment due by %s.',
                        $fee['fee_name'],
                        $fee['fee_category'],
                        Money::format($fee['amount']),
                        $fee['year_name'],
                        $fee['term_name'],
                        date('d M Y', strtotime($fee['payment_deadline']))
                    ),
                    'fee_definition_id'=> $feeId,
                    'fee_name'         => $fee['fee_name'],
                    'amount'           => $fee['amount'],
                    'due_date'         => $fee['payment_deadline'],
                    'academic_year_id' => (int)$fee['academic_year_id'],
                    'term_id'          => (int)$fee['term_id'],
                    'target_type'      => count($newlyAssignedStudentIds) === 1 ? 'Individual' : 'Selected Students',
                ], $newlyAssignedStudentIds, $userId);
            }

            FinancialAuditLog::record(
                $userId,
                Auth::primaryRole(),
                'fee_activated',
                'fee_definition',
                (string)$feeId,
                null,
                ['status' => $fee['status']],
                ['status' => 'Active', 'newly_assigned_count' => count($newlyAssignedStudentIds), 'total_assigned' => count($affectedStudentIds)]
            );

            if ($startedTx) {
                $db->commit();
            }
            return count($newlyAssignedStudentIds);
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function changeStatus(int $feeId, string $newStatus, int $userId): void
    {
        if (!in_array($newStatus, ['Draft', 'Active', 'Inactive', 'Archived'], true)) {
            throw new \InvalidArgumentException('Invalid fee status.');
        }

        $fee = self::find($feeId);
        if (!$fee) {
            throw new \InvalidArgumentException('Fee not found.');
        }

        if ($newStatus === 'Active') {
            self::activateAndAssign($feeId, $userId, [], true);
            return;
        }

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }
        try {
            Database::query("UPDATE fee_definitions SET status = ?, updated_by = ?, updated_at = NOW() WHERE id = ?", [$newStatus, $userId, $feeId]);
            if ($newStatus === 'Inactive' || $newStatus === 'Archived') {
                // Only deactivate unpaid obligations on inactive/archived if no payments exist, or recalculate summaries
                $obls = Database::fetchAll("SELECT DISTINCT student_id FROM student_fee_obligations WHERE fee_definition_id = ?", [$feeId]);
                foreach ($obls as $o) {
                    FinanceAccount::recalculateStudentSummary((int)$o['student_id'], (int)$fee['academic_year_id'], (int)$fee['term_id']);
                }
            }

            FinancialAuditLog::record(
                $userId,
                Auth::primaryRole(),
                'fee_' . strtolower($newStatus),
                'fee_definition',
                (string)$feeId,
                null,
                ['status' => $fee['status']],
                ['status' => $newStatus]
            );

            if ($startedTx) {
                $db->commit();
            }
        } catch (\Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function getAssignedStudents(int $feeId): array
    {
        return Database::fetchAll("
            SELECT sfo.*,
                   s.student_id as student_code, s.first_name, s.last_name,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name
            FROM student_fee_obligations sfo
            JOIN students s ON s.id = sfo.student_id
            JOIN classes c ON c.id = s.current_class_id
            JOIN departments d ON d.id = s.department_id
            WHERE sfo.fee_definition_id = ? AND sfo.is_active = 1
            ORDER BY s.first_name ASC, s.last_name ASC
        ", [$feeId]);
    }
}
