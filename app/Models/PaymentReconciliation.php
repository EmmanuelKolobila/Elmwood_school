<?php
/**
 * Payment Reconciliation Model
 * Reviews Paystack, Bank Transfer, and Cash transactions, detects duplicates,
 * and parses bank statement CSV uploads without auto-confirming unverified student payments.
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Money;

class PaymentReconciliation
{
    public static function listAll(?string $statusFilter = null, ?string $channelFilter = null): array
    {
        $where = ['1=1'];
        $params = [];
        if ($statusFilter && $statusFilter !== 'All') {
            $where[] = 'pr.reconciliation_status = ?';
            $params[] = $statusFilter;
        }
        if ($channelFilter && $channelFilter !== 'All') {
            $where[] = 'pr.source_channel = ?';
            $params[] = $channelFilter;
        }

        return Database::fetchAll("
            SELECT pr.*,
                   pt.transaction_ref, pt.receipt_number, pt.amount as tx_amount, pt.payment_method,
                   pt.payment_status, pt.payment_date, pt.gateway_reference,
                   s.student_id as student_code, s.first_name, s.last_name,
                   bsu.batch_ref, bsu.filename as statement_filename,
                   u.first_name as reconciler_first, u.last_name as reconciler_last
            FROM payment_reconciliations pr
            LEFT JOIN payment_transactions pt ON pt.id = pr.payment_transaction_id
            LEFT JOIN students s ON s.id = pt.student_id
            LEFT JOIN bank_statement_uploads bsu ON bsu.id = pr.statement_upload_id
            LEFT JOIN users u ON u.id = pr.reconciled_by
            WHERE " . implode(' AND ', $where) . "
            ORDER BY FIELD(pr.reconciliation_status, 'Discrepancy', 'Unmatched', 'Pending', 'Matched'), pr.created_at DESC
        ", $params);
    }

    public static function getDuplicateWarnings(): array
    {
        return Database::fetchAll("
            SELECT gateway_reference, COUNT(*) as dup_count, SUM(amount) as total_amount
            FROM payment_transactions
            WHERE gateway_reference IS NOT NULL AND gateway_reference != ''
            GROUP BY gateway_reference
            HAVING COUNT(*) > 1
        ");
    }

    public static function getSummaryCounts(): array
    {
        $row = Database::fetchOne("
            SELECT
                SUM(CASE WHEN reconciliation_status = 'Matched' THEN 1 ELSE 0 END) as matched_count,
                SUM(CASE WHEN reconciliation_status = 'Unmatched' THEN 1 ELSE 0 END) as unmatched_count,
                SUM(CASE WHEN reconciliation_status = 'Pending' THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN reconciliation_status = 'Discrepancy' THEN 1 ELSE 0 END) as discrepancy_count
            FROM payment_reconciliations
        ");
        return [
            'matched'     => (int)($row['matched_count'] ?? 0),
            'unmatched'   => (int)($row['unmatched_count'] ?? 0),
            'pending'     => (int)($row['pending_count'] ?? 0),
            'discrepancy' => (int)($row['discrepancy_count'] ?? 0),
        ];
    }

    /**
     * Update reconciliation status manually by administrator
     */
    public static function updateStatus(int $id, string $status, ?string $notes, int $adminUserId): void
    {
        if (!in_array($status, ['Matched', 'Unmatched', 'Pending', 'Discrepancy'], true)) {
            throw new \InvalidArgumentException('Invalid reconciliation status.');
        }

        $old = Database::fetchOne("SELECT * FROM payment_reconciliations WHERE id = ?", [$id]);
        if (!$old) {
            throw new \InvalidArgumentException('Reconciliation entry not found.');
        }

        Database::query("
            UPDATE payment_reconciliations
            SET reconciliation_status = ?, discrepancy_notes = ?, reconciled_by = ?, reconciled_at = NOW(), updated_at = NOW()
            WHERE id = ?
        ", [$status, $notes, $adminUserId, $id]);

        FinancialAuditLog::record(
            $adminUserId,
            Auth::primaryRole(),
            'reconciliation_updated',
            'payment_reconciliation',
            (string)$id,
            null,
            ['status' => $old['reconciliation_status']],
            ['status' => $status, 'notes' => $notes]
        );
    }

    /**
     * Upload and parse a CSV bank statement (columns: date, reference, amount)
     * Matches existing verified transactions; creates 'Unmatched' or 'Discrepancy' records for review.
     * NEVER auto-marks an unmatched bank statement row as a confirmed student payment!
     */
    public static function importBankStatementCsv(array $file, int $adminUserId): array
    {
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \InvalidArgumentException('Please upload a valid CSV bank statement file.');
        }

        $tmpPath = $file['tmp_name'];
        $handle = fopen($tmpPath, 'r');
        if (!$handle) {
            throw new \RuntimeException('Unable to read uploaded bank statement file.');
        }

        $dir = dirname(__DIR__, 2) . '/storage/private_uploads/statements/' . date('Y/m');
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        $batchRef = 'STMT-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $destPath = $dir . '/' . $batchRef . '.csv';
        copy($tmpPath, $destPath);

        Database::query("
            INSERT INTO bank_statement_uploads (batch_ref, filename, file_path, uploaded_by, row_count, matched_count, created_at)
            VALUES (?, ?, ?, ?, 0, 0, NOW())
        ", [$batchRef, basename((string)$file['name']), 'statements/' . date('Y/m') . '/' . $batchRef . '.csv', $adminUserId]);
        $uploadId = (int)Database::lastInsertId();

        $rowCount = 0;
        $matchedCount = 0;
        $headerSkipped = false;

        while (($cols = fgetcsv($handle)) !== false) {
            if (!$headerSkipped) {
                $headerSkipped = true;
                if (isset($cols[0]) && stripos((string)$cols[0], 'date') !== false) {
                    continue;
                }
            }
            if (count($cols) < 3) {
                continue;
            }
            $extDate = date('Y-m-d', strtotime(trim((string)$cols[0])) ?: time());
            $extRef = trim((string)$cols[1]);
            $extAmt = Money::normalize(preg_replace('/[^0-9.\-]/', '', (string)$cols[2]));

            if ($extRef === '' || Money::compare($extAmt, '0.00') <= 0) {
                continue;
            }
            $rowCount++;

            // Look for existing verified transaction matching gateway_reference or transaction_ref
            $tx = Database::fetchOne("
                SELECT * FROM payment_transactions
                WHERE (gateway_reference = ? OR transaction_ref = ?)
                  AND payment_status IN ('Successful', 'Partially Refunded')
                LIMIT 1
            ", [$extRef, $extRef]);

            if ($tx) {
                if (Money::compare($tx['amount'], $extAmt) === 0) {
                    $status = 'Matched';
                    $note = 'Matched against bank statement ' . $batchRef;
                    $matchedCount++;
                } else {
                    $status = 'Discrepancy';
                    $note = 'Amount discrepancy: Bank statement shows ' . Money::format($extAmt) . ', ledger shows ' . Money::format($tx['amount']);
                }

                $existingRec = Database::fetchOne("SELECT id FROM payment_reconciliations WHERE payment_transaction_id = ? LIMIT 1", [(int)$tx['id']]);
                if ($existingRec) {
                    Database::query("
                        UPDATE payment_reconciliations
                        SET statement_upload_id = ?, external_reference = ?, external_amount = ?, external_date = ?,
                            reconciliation_status = ?, discrepancy_notes = ?, reconciled_by = ?, reconciled_at = NOW(), updated_at = NOW()
                        WHERE id = ?
                    ", [$uploadId, $extRef, $extAmt, $extDate, $status, $note, $adminUserId, (int)$existingRec['id']]);
                } else {
                    Database::query("
                        INSERT INTO payment_reconciliations (
                            payment_transaction_id, statement_upload_id, external_reference, external_amount,
                            external_date, source_channel, reconciliation_status, discrepancy_notes, reconciled_by, reconciled_at, created_at
                        ) VALUES (?, ?, ?, ?, ?, 'Bank Statement', ?, ?, ?, NOW(), NOW())
                    ", [(int)$tx['id'], $uploadId, $extRef, $extAmt, $extDate, $status, $note, $adminUserId]);
                }
            } else {
                // Unmatched: DO NOT auto-confirm as a student payment!
                Database::query("
                    INSERT INTO payment_reconciliations (
                        payment_transaction_id, statement_upload_id, external_reference, external_amount,
                        external_date, source_channel, reconciliation_status, discrepancy_notes, created_at
                    ) VALUES (NULL, ?, ?, ?, ?, 'Bank Statement', 'Unmatched', 'No verified student payment matches this bank reference. Requires manual verification.', NOW())
                ", [$uploadId, $extRef, $extAmt, $extDate]);
            }
        }
        fclose($handle);

        Database::query("UPDATE bank_statement_uploads SET row_count = ?, matched_count = ? WHERE id = ?", [$rowCount, $matchedCount, $uploadId]);

        FinancialAuditLog::record($adminUserId, Auth::primaryRole(), 'bank_statement_imported', 'bank_statement', (string)$uploadId, null, null, ['batch_ref' => $batchRef, 'rows' => $rowCount, 'matched' => $matchedCount]);

        return ['batch_ref' => $batchRef, 'row_count' => $rowCount, 'matched_count' => $matchedCount];
    }
}
