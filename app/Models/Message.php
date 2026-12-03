<?php
/**
 * Communication & Bulk Message Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Message
{
    /**
     * Get all dispatched broadcast messages
     */
    public static function all(int $limit = 50): array
    {
        return Database::fetchAll("
            SELECT m.*, 
                   u.first_name as sender_first_name, u.last_name as sender_last_name,
                   c.name as class_name, c.nickname as class_nickname,
                   (SELECT COUNT(*) FROM message_recipients mr WHERE mr.message_id = m.id) as total_recipients,
                   (SELECT COUNT(*) FROM message_recipients mr WHERE mr.message_id = m.id AND mr.is_read = 1) as read_count
            FROM messages m
            JOIN users u ON u.id = m.sender_id
            LEFT JOIN classes c ON c.id = m.class_id
            ORDER BY m.created_at DESC
            LIMIT ?
        ", [$limit]);
    }

    /**
     * Find single message by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetch("
            SELECT m.*, 
                   u.first_name as sender_first_name, u.last_name as sender_last_name,
                   c.name as class_name, c.nickname as class_nickname
            FROM messages m
            JOIN users u ON u.id = m.sender_id
            LEFT JOIN classes c ON c.id = m.class_id
            WHERE m.id = ?
            LIMIT 1
        ", [$id]);
    }

    /**
     * Get recipients of a message with read status
     */
    public static function getRecipients(int $messageId): array
    {
        return Database::fetchAll("
            SELECT mr.*, 
                   u.first_name, u.last_name, u.email, u.phone
            FROM message_recipients mr
            JOIN users u ON u.id = mr.user_id
            WHERE mr.message_id = ?
            ORDER BY u.last_name ASC, u.first_name ASC
        ", [$messageId]);
    }

    /**
     * Send bulk message to specified group
     */
    public static function send(array $data): int
    {
        $db = Database::getConnection();

        $senderId = (int)$data['sender_id'];
        $group = $data['recipient_group'];
        $classId = !empty($data['class_id']) ? (int)$data['class_id'] : null;
        $title = trim((string)$data['title']);
        $content = trim((string)$data['content']);
        $attachment = $data['attachment_path'] ?? null;
        $individualUserId = !empty($data['individual_user_id']) ? (int)$data['individual_user_id'] : null;

        // 1. Insert message header
        $stmt = $db->prepare("
            INSERT INTO messages (sender_id, recipient_group, class_id, title, content, attachment_path, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$senderId, $group, $classId, $title, $content, $attachment]);
        $messageId = (int)$db->lastInsertId();

        // 2. Determine target user IDs based on group
        $targetUserIds = [];

        switch ($group) {
            case 'All Parents':
                $rows = Database::fetchAll("SELECT user_id FROM parents");
                $targetUserIds = array_column($rows, 'user_id');
                break;

            case 'Class Parents':
                if ($classId) {
                    $rows = Database::fetchAll("
                        SELECT DISTINCT p.user_id 
                        FROM parents p
                        JOIN student_parents sp ON sp.parent_id = p.id
                        JOIN students s ON s.id = sp.student_id
                        WHERE s.current_class_id = ? AND s.status = 'Active'
                    ", [$classId]);
                    $targetUserIds = array_column($rows, 'user_id');
                }
                break;

            case 'Individual Parent':
                if ($individualUserId) {
                    $targetUserIds = [$individualUserId];
                }
                break;

            case 'All Teachers':
                $rows = Database::fetchAll("
                    SELECT DISTINCT u.id 
                    FROM users u
                    JOIN user_roles ur ON ur.user_id = u.id
                    JOIN roles r ON r.id = ur.role_id
                    WHERE r.role_key IN ('class_teacher', 'subject_teacher', 'head_teacher')
                      AND u.status = 'active'
                ");
                $targetUserIds = array_column($rows, 'id');
                break;

            case 'All Staff':
                $rows = Database::fetchAll("
                    SELECT DISTINCT u.id 
                    FROM users u
                    JOIN user_roles ur ON ur.user_id = u.id
                    JOIN roles r ON r.id = ur.role_id
                    WHERE r.role_key NOT IN ('parent', 'student')
                      AND u.status = 'active'
                ");
                $targetUserIds = array_column($rows, 'id');
                break;
        }

        // Deduplicate
        $targetUserIds = array_unique(array_filter(array_map('intval', $targetUserIds)));

        // 3. Insert recipients & notifications
        if (!empty($targetUserIds)) {
            $recStmt = $db->prepare("INSERT INTO message_recipients (message_id, user_id, is_read) VALUES (?, ?, 0)");
            $notifStmt = $db->prepare("
                INSERT INTO notifications (user_id, title, message, type, icon, link_url, created_at)
                VALUES (?, ?, ?, 'info', 'fa-bullhorn', ?, NOW())
            ");

            foreach ($targetUserIds as $uId) {
                $recStmt->execute([$messageId, $uId]);
                $notifStmt->execute([
                    $uId,
                    $title,
                    substr($content, 0, 150) . (strlen($content) > 150 ? '...' : ''),
                    '/announcements'
                ]);
            }
        }

        return $messageId;
    }

    /**
     * Get inbox messages for a specific user
     */
    public static function forUser(int $userId, int $limit = 30): array
    {
        return Database::fetchAll("
            SELECT m.*, mr.is_read, mr.read_at,
                   u.first_name as sender_first_name, u.last_name as sender_last_name
            FROM message_recipients mr
            JOIN messages m ON m.id = mr.message_id
            JOIN users u ON u.id = m.sender_id
            WHERE mr.user_id = ?
            ORDER BY m.created_at DESC
            LIMIT ?
        ", [$userId, $limit]);
    }

    /**
     * Mark message as read for user
     */
    public static function markAsRead(int $messageId, int $userId): bool
    {
        $db = Database::getConnection();
        return $db->prepare("
            UPDATE message_recipients 
            SET is_read = 1, read_at = NOW() 
            WHERE message_id = ? AND user_id = ?
        ")->execute([$messageId, $userId]);
    }
}
