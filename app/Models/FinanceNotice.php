<?php
/**
 * Finance Notice & Reminder Model
 * Integrates Fee Notices with the existing Notification system without duplication
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Auth;
use App\Helpers\Database;

class FinanceNotice
{
    public const CATEGORIES = [
        'New Academic Fee',
        'New Additional Fee',
        'Examination Fee',
        'Fee Change',
        'Upcoming Deadline',
        'Outstanding Balance',
        'Instalment Deadline',
        'Payment Confirmation',
        'Payment Rejection',
        'Payment Reminder',
    ];

    public static function generateRef(): string
    {
        return 'EIS-NTC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    /**
     * Send notice to parents of specified student IDs, deduplicating by (user_id, student_id)
     */
    public static function sendForStudents(array $noticeData, array $studentIds, int $senderUserId): int
    {
        $studentIds = array_values(array_unique(array_filter(array_map('intval', $studentIds), fn($v) => $v > 0)));
        if (empty($studentIds)) {
            return 0;
        }

        $noticeRef = self::generateRef();
        $category = in_array($noticeData['notice_category'] ?? '', self::CATEGORIES, true)
            ? $noticeData['notice_category']
            : 'Payment Reminder';

        Database::query("
            INSERT INTO finance_notices (
                notice_ref, notice_category, title, message, fee_definition_id, fee_name,
                amount, due_date, academic_year_id, term_id, target_type, target_id, sent_by, sent_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ", [
            $noticeRef,
            $category,
            trim($noticeData['title']),
            trim($noticeData['message']),
            !empty($noticeData['fee_definition_id']) ? (int)$noticeData['fee_definition_id'] : null,
            $noticeData['fee_name'] ?? null,
            isset($noticeData['amount']) && $noticeData['amount'] !== '' ? $noticeData['amount'] : null,
            !empty($noticeData['due_date']) ? $noticeData['due_date'] : null,
            !empty($noticeData['academic_year_id']) ? (int)$noticeData['academic_year_id'] : null,
            !empty($noticeData['term_id']) ? (int)$noticeData['term_id'] : null,
            $noticeData['target_type'] ?? 'Selected Students',
            !empty($noticeData['target_id']) ? (int)$noticeData['target_id'] : null,
            $senderUserId,
        ]);

        $noticeId = (int)Database::lastInsertId();

        $ph = implode(',', array_fill(0, count($studentIds), '?'));
        $parentLinks = Database::fetchAll("
            SELECT DISTINCT sp.student_id, p.id as parent_id, p.user_id, s.first_name, s.last_name
            FROM student_parents sp
            JOIN parents p ON p.id = sp.parent_id
            JOIN users u ON u.id = p.user_id
            JOIN students s ON s.id = sp.student_id
            WHERE sp.student_id IN ({$ph}) AND u.status = 'active'
        ", $studentIds);

        $db = Database::getConnection();
        $insertRec = $db->prepare("
            INSERT IGNORE INTO finance_notice_recipients (
                finance_notice_id, parent_id, user_id, student_id, notification_id, is_read, created_at
            ) VALUES (?, ?, ?, ?, ?, 0, NOW())
        ");

        $notifType = match ($category) {
            'Payment Confirmation' => 'success',
            'Payment Rejection', 'Overdue Payments' => 'urgent',
            'Upcoming Deadline', 'Instalment Deadline', 'Outstanding Balance' => 'warning',
            default => 'info',
        };

        $sentCount = 0;
        $notifiedUserStudentPairs = [];

        foreach ($parentLinks as $link) {
            $uId = (int)$link['user_id'];
            $sId = (int)$link['student_id'];
            $pairKey = "{$uId}:{$sId}";
            if (isset($notifiedUserStudentPairs[$pairKey])) {
                continue;
            }
            $notifiedUserStudentPairs[$pairKey] = true;

            $notifId = Notification::sendToUser(
                $uId,
                $noticeData['title'] . ' (' . $link['first_name'] . ')',
                $noticeData['message'],
                $notifType,
                'fa-file-invoice-dollar',
                '/parent/fees/notices?child_id=' . $sId
            );

            $insertRec->execute([
                $noticeId,
                (int)$link['parent_id'],
                $uId,
                $sId,
                $notifId,
            ]);
            $sentCount++;
        }

        FinancialAuditLog::record(
            $senderUserId,
            Auth::primaryRole(),
            'finance_notice_sent',
            'finance_notice',
            (string)$noticeId,
            count($studentIds) === 1 ? $studentIds[0] : null,
            null,
            ['notice_ref' => $noticeRef, 'category' => $category, 'recipient_count' => $sentCount]
        );

        return $sentCount;
    }

    /**
     * Resolve target student IDs from Admin selection and send notice
     */
    public static function sendTargetedNotice(array $post, int $senderUserId): int
    {
        $targetType = $post['target_type'] ?? 'All Parents';
        $yearId = !empty($post['academic_year_id']) ? (int)$post['academic_year_id'] : null;
        $termId = !empty($post['term_id']) ? (int)$post['term_id'] : null;

        $studentIds = [];
        $targetId = null;

        switch ($targetType) {
            case 'All Parents':
                $rows = Database::fetchAll("SELECT id FROM students WHERE status = 'Active'");
                $studentIds = array_column($rows, 'id');
                break;
            case 'Department':
                $targetId = (int)($post['department_id'] ?? 0);
                $rows = Database::fetchAll("SELECT id FROM students WHERE status = 'Active' AND department_id = ?", [$targetId]);
                $studentIds = array_column($rows, 'id');
                break;
            case 'Class':
                $targetId = (int)($post['class_id'] ?? 0);
                $rows = Database::fetchAll("SELECT id FROM students WHERE status = 'Active' AND current_class_id = ?", [$targetId]);
                $studentIds = array_column($rows, 'id');
                break;
            case 'Selected Students':
                $studentIds = array_map('intval', $post['student_ids'] ?? []);
                break;
            case 'Outstanding Balances':
                $rows = Database::fetchAll("
                    SELECT DISTINCT sfas.student_id FROM student_fee_account_summaries sfas
                    WHERE sfas.outstanding_balance > 0
                      " . ($yearId ? "AND sfas.academic_year_id = " . $yearId : "") . "
                      " . ($termId ? "AND sfas.term_id = " . $termId : "")
                );
                $studentIds = array_column($rows, 'student_id');
                break;
            case 'Overdue Payments':
                $rows = Database::fetchAll("
                    SELECT DISTINCT sfas.student_id FROM student_fee_account_summaries sfas
                    WHERE sfas.has_overdue = 1 AND sfas.outstanding_balance > 0
                      " . ($yearId ? "AND sfas.academic_year_id = " . $yearId : "") . "
                      " . ($termId ? "AND sfas.term_id = " . $termId : "")
                );
                $studentIds = array_column($rows, 'student_id');
                break;
        }

        $feeName = trim((string)($post['fee_name'] ?? ''));
        $feeDefId = !empty($post['fee_definition_id']) ? (int)$post['fee_definition_id'] : null;
        if ($feeDefId && $feeName === '') {
            $fd = FeeDefinition::find($feeDefId);
            if ($fd) {
                $feeName = $fd['fee_name'];
            }
        }

        $post['fee_name'] = $feeName;
        $post['target_id'] = $targetId;

        return self::sendForStudents($post, $studentIds, $senderUserId);
    }

    public static function getDeliveryHistory(int $limit = 50): array
    {
        return Database::fetchAll("
            SELECT fn.*,
                   y.name as year_name, t.name as term_name,
                   u.first_name as sender_first, u.last_name as sender_last,
                   (SELECT COUNT(*) FROM finance_notice_recipients fnr WHERE fnr.finance_notice_id = fn.id) as recipient_count,
                   (SELECT COUNT(*) FROM finance_notice_recipients fnr WHERE fnr.finance_notice_id = fn.id AND fnr.is_read = 1) as read_count
            FROM finance_notices fn
            LEFT JOIN academic_years y ON y.id = fn.academic_year_id
            LEFT JOIN academic_terms t ON t.id = fn.term_id
            JOIN users u ON u.id = fn.sent_by
            ORDER BY fn.sent_at DESC, fn.id DESC
            LIMIT ?
        ", [$limit]);
    }

    public static function forParentUser(int $userId, ?int $studentId = null): array
    {
        $where = ['fnr.user_id = ?'];
        $params = [$userId];
        if ($studentId) {
            $where[] = '(fnr.student_id = ? OR fnr.student_id IS NULL)';
            $params[] = $studentId;
        }

        return Database::fetchAll("
            SELECT fnr.id as recipient_id, fnr.is_read, fnr.read_at, fnr.student_id,
                   fn.notice_ref, fn.notice_category, fn.title, fn.message, fn.fee_name,
                   fn.amount, fn.due_date, fn.sent_at,
                   s.first_name as student_first, s.last_name as student_last, s.student_id as student_code
            FROM finance_notice_recipients fnr
            JOIN finance_notices fn ON fn.id = fnr.finance_notice_id
            LEFT JOIN students s ON s.id = fnr.student_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY fn.sent_at DESC, fnr.id DESC
        ", $params);
    }

    public static function markRead(int $recipientId, int $userId): bool
    {
        $rec = Database::fetchOne("SELECT * FROM finance_notice_recipients WHERE id = ? AND user_id = ?", [$recipientId, $userId]);
        if (!$rec) {
            return false;
        }
        Database::query("UPDATE finance_notice_recipients SET is_read = 1, read_at = COALESCE(read_at, NOW()) WHERE id = ?", [$recipientId]);
        if (!empty($rec['notification_id'])) {
            Database::query("UPDATE notifications SET is_read = 1, read_at = COALESCE(read_at, NOW()) WHERE id = ? AND user_id = ?", [(int)$rec['notification_id'], $userId]);
        }
        return true;
    }
}
