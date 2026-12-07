<?php
/**
 * Fee Instalment Model
 * Manages instalment schedules per fee and tracks per-student instalment progress
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;

class FeeInstalment
{
    public static function forFee(int $feeDefinitionId): array
    {
        return Database::fetchAll("
            SELECT * FROM fee_instalments
            WHERE fee_definition_id = ? AND is_active = 1
            ORDER BY instalment_number ASC
        ", [$feeDefinitionId]);
    }

    /**
     * Save or replace instalment schedule for a fee definition
     * Prevents total instalments from exceeding the fee amount unless explicitly approved
     */
    public static function saveSchedule(int $feeDefinitionId, array $items, int $userId, bool $allowExceed = false): void
    {
        $fee = FeeDefinition::find($feeDefinitionId);
        if (!$fee) {
            throw new \InvalidArgumentException('Fee definition not found.');
        }

        if (empty($items)) {
            throw new \InvalidArgumentException('Please define at least one instalment.');
        }

        $totalInst = '0.00';
        $cleanItems = [];
        $num = 1;
        foreach ($items as $item) {
            $amt = Money::normalize($item['amount'] ?? '0');
            if (Money::compare($amt, '0.00') <= 0) {
                continue;
            }
            $due = trim((string)($item['due_date'] ?? ''));
            if ($due === '') {
                throw new \InvalidArgumentException('Each instalment must have a deadline date.');
            }
            $title = trim((string)($item['title'] ?? "Instalment {$num}"));
            $cleanItems[] = [
                'number'   => $num++,
                'title'    => $title !== '' ? $title : "Instalment " . ($num - 1),
                'amount'   => $amt,
                'due_date' => $due,
            ];
            $totalInst = Money::add($totalInst, $amt);
        }

        if (empty($cleanItems)) {
            throw new \InvalidArgumentException('No valid instalment amounts provided.');
        }

        if (!$allowExceed && Money::compare($totalInst, $fee['amount']) > 0) {
            throw new \InvalidArgumentException(
                'Total instalment schedule (' . Money::format($totalInst) . ') exceeds the fee amount (' . Money::format($fee['amount']) . '). Check the explicit override option if intended.'
            );
        }

        $db = Database::getConnection();
        $startedTx = !$db->inTransaction();
        if ($startedTx) {
            $db->beginTransaction();
        }

        try {
            $old = self::forFee($feeDefinitionId);
            Database::query("DELETE FROM fee_instalments WHERE fee_definition_id = ?", [$feeDefinitionId]);

            $stmt = $db->prepare("
                INSERT INTO fee_instalments (fee_definition_id, instalment_number, title, amount, due_date, is_active, created_by, created_at)
                VALUES (?, ?, ?, ?, ?, 1, ?, NOW())
            ");
            foreach ($cleanItems as $ci) {
                $stmt->execute([$feeDefinitionId, $ci['number'], $ci['title'], $ci['amount'], $ci['due_date'], $userId]);
            }

            Database::query("UPDATE fee_definitions SET is_instalment_enabled = 1, allow_partial_payment = 1, updated_by = ? WHERE id = ?", [$userId, $feeDefinitionId]);

            // Sync all student obligations for this fee
            $obls = Database::fetchAll("SELECT id FROM student_fee_obligations WHERE fee_definition_id = ? AND is_active = 1", [$feeDefinitionId]);
            foreach ($obls as $o) {
                self::syncForObligation((int)$o['id']);
            }

            FinancialAuditLog::record(
                $userId,
                Auth::primaryRole(),
                'instalment_schedule_saved',
                'fee_instalment',
                (string)$feeDefinitionId,
                null,
                $old,
                $cleanItems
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

    public static function toggleFeeInstalments(int $feeDefinitionId, bool $enabled, int $userId): void
    {
        Database::query("UPDATE fee_definitions SET is_instalment_enabled = ?, updated_by = ? WHERE id = ?", [$enabled ? 1 : 0, $userId, $feeDefinitionId]);
        FinancialAuditLog::record($userId, Auth::primaryRole(), $enabled ? 'instalments_enabled' : 'instalments_disabled', 'fee_definition', (string)$feeDefinitionId);
    }

    /**
     * Synchronize student_instalment_records using deterministic waterfall over paid_amount + adjustment_amount
     */
    public static function syncForObligation(int $obligationId): void
    {
        $obl = Database::fetchOne("
            SELECT sfo.*, fd.is_instalment_enabled
            FROM student_fee_obligations sfo
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            WHERE sfo.id = ?
        ", [$obligationId]);

        if (!$obl) {
            return;
        }

        $instalments = self::forFee((int)$obl['fee_definition_id']);
        if (empty($instalments) || (int)$obl['is_instalment_enabled'] === 0) {
            Database::query("DELETE FROM student_instalment_records WHERE student_fee_obligation_id = ?", [$obligationId]);
            return;
        }

        $remainingPaid = Money::add($obl['paid_amount'], $obl['adjustment_amount']);
        $today = date('Y-m-d');
        $db = Database::getConnection();

        $upsert = $db->prepare("
            INSERT INTO student_instalment_records (
                student_fee_obligation_id, fee_instalment_id, student_id,
                amount_due, amount_paid, balance, due_date, status, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE
                amount_due = VALUES(amount_due),
                amount_paid = VALUES(amount_paid),
                balance = VALUES(balance),
                due_date = VALUES(due_date),
                status = VALUES(status),
                updated_at = NOW()
        ");

        $activeInstIds = [];
        foreach ($instalments as $inst) {
            $instId = (int)$inst['id'];
            $activeInstIds[] = $instId;
            $dueAmt = Money::normalize($inst['amount']);
            if (Money::compare($remainingPaid, $dueAmt) >= 0) {
                $paidForThis = $dueAmt;
                $remainingPaid = Money::sub($remainingPaid, $dueAmt);
            } elseif (Money::compare($remainingPaid, '0.00') > 0) {
                $paidForThis = $remainingPaid;
                $remainingPaid = '0.00';
            } else {
                $paidForThis = '0.00';
            }

            $bal = Money::maxZero(Money::sub($dueAmt, $paidForThis));
            if (Money::compare($bal, '0.00') <= 0) {
                $status = 'Paid';
            } elseif ($inst['due_date'] < $today) {
                $status = 'Overdue';
            } elseif (Money::compare($paidForThis, '0.00') > 0) {
                $status = 'Partially Paid';
            } else {
                $status = 'Pending';
            }

            $upsert->execute([
                $obligationId,
                $instId,
                (int)$obl['student_id'],
                $dueAmt,
                $paidForThis,
                $bal,
                $inst['due_date'],
                $status,
            ]);
        }

        if (!empty($activeInstIds)) {
            $ph = implode(',', array_fill(0, count($activeInstIds), '?'));
            Database::query(
                "DELETE FROM student_instalment_records WHERE student_fee_obligation_id = ? AND fee_instalment_id NOT IN ({$ph})",
                array_merge([$obligationId], $activeInstIds)
            );
        }
    }

    public static function getScheduleForStudent(int $studentId, ?int $yearId = null, ?int $termId = null): array
    {
        $where = ['sir.student_id = ?', "fd.status = 'Active'", 'sfo.is_active = 1', 'fd.is_instalment_enabled = 1'];
        $params = [$studentId];
        if ($yearId) {
            $where[] = 'sfo.academic_year_id = ?';
            $params[] = $yearId;
        }
        if ($termId) {
            $where[] = 'sfo.term_id = ?';
            $params[] = $termId;
        }

        return Database::fetchAll("
            SELECT sir.*,
                   fi.instalment_number, fi.title as instalment_title,
                   fd.id as fee_definition_id, fd.fee_name, fd.fee_code, fd.amount as total_fee_amount,
                   sfo.balance as obligation_balance
            FROM student_instalment_records sir
            JOIN fee_instalments fi ON fi.id = sir.fee_instalment_id
            JOIN student_fee_obligations sfo ON sfo.id = sir.student_fee_obligation_id
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY sir.due_date ASC, fi.instalment_number ASC
        ", $params);
    }

    public static function getAdminOverview(?int $yearId = null, ?int $termId = null, ?string $statusFilter = null): array
    {
        $where = ['sfo.is_active = 1', "fd.status = 'Active'", 'fd.is_instalment_enabled = 1'];
        $params = [];
        if ($yearId) {
            $where[] = 'sfo.academic_year_id = ?';
            $params[] = $yearId;
        }
        if ($termId) {
            $where[] = 'sfo.term_id = ?';
            $params[] = $termId;
        }
        if ($statusFilter) {
            $where[] = 'sir.status = ?';
            $params[] = $statusFilter;
        }

        return Database::fetchAll("
            SELECT sir.*,
                   fi.instalment_number, fi.title as instalment_title,
                   fd.fee_name, fd.fee_code, fd.amount as total_fee_amount,
                   s.student_id as student_code, s.first_name, s.last_name,
                   c.name as class_name, c.nickname as class_nickname
            FROM student_instalment_records sir
            JOIN fee_instalments fi ON fi.id = sir.fee_instalment_id
            JOIN student_fee_obligations sfo ON sfo.id = sir.student_fee_obligation_id
            JOIN fee_definitions fd ON fd.id = sfo.fee_definition_id
            JOIN students s ON s.id = sir.student_id
            JOIN classes c ON c.id = s.current_class_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY sir.due_date ASC, s.first_name ASC
        ", $params);
    }
}
