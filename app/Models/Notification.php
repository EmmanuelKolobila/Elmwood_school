<?php
/**
 * System Notification Model
 * Alerts for Student Drop-offs, Pickups, GPS Approach, and Gate Arrival
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Notification
{
    /**
     * Send notification to a specific user
     */
    public static function sendToUser(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        string $icon = 'fa-bell',
        ?string $linkUrl = null
    ): int {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO notifications 
            (user_id, title, message, type, icon, link_url, is_read, created_at)
            VALUES (?, ?, ?, ?, ?, ?, 0, NOW())
        ");
        $stmt->execute([
            $userId,
            $title,
            $message,
            $type,
            $icon,
            $linkUrl,
        ]);

        return (int)$db->lastInsertId();
    }

    /**
     * Broadcast notification to all users holding specified role slugs
     */
    public static function sendToRoles(
        array $roleKeys,
        string $title,
        string $message,
        string $type = 'info',
        string $icon = 'fa-bell',
        ?string $linkUrl = null
    ): int {
        if (empty($roleKeys)) {
            return 0;
        }

        $placeholders = implode(',', array_fill(0, count($roleKeys), '?'));
        $users = Database::fetchAll("
            SELECT DISTINCT u.id 
            FROM users u
            JOIN user_roles ur ON ur.user_id = u.id
            JOIN roles r ON r.id = ur.role_id
            WHERE r.role_key IN ({$placeholders}) AND u.status = 'active'
        ", $roleKeys);

        $count = 0;
        foreach ($users as $u) {
            self::sendToUser((int)$u['id'], $title, $message, $type, $icon, $linkUrl);
            $count++;
        }

        return $count;
    }

    /**
     * Notify the class teacher of a specific student
     */
    public static function sendToStudentClassTeacher(
        int $studentId,
        string $title,
        string $message,
        string $type = 'info',
        string $icon = 'fa-bell',
        ?string $linkUrl = null
    ): bool {
        $teacherUser = Database::fetch("
            SELECT u.id 
            FROM students s
            JOIN teacher_subjects ts ON ts.class_id = s.current_class_id AND ts.is_class_teacher = 1
            JOIN teachers t ON t.id = ts.teacher_id
            JOIN users u ON u.id = t.user_id
            WHERE s.id = ?
            LIMIT 1
        ", [$studentId]);

        if ($teacherUser) {
            self::sendToUser((int)$teacherUser['id'], $title, $message, $type, $icon, $linkUrl);
            return true;
        }

        return false;
    }

    /**
     * Notify all teachers (class teacher and allocated teachers) of a specific student
     */
    public static function sendToStudentTeachers(
        int $studentId,
        string $title,
        string $message,
        string $type = 'info',
        string $icon = 'fa-bell',
        ?string $linkUrl = null
    ): int {
        $teacherUsers = Database::fetchAll("
            SELECT DISTINCT u.id 
            FROM students s
            JOIN teacher_subjects ts ON ts.class_id = s.current_class_id
            JOIN teachers t ON t.id = ts.teacher_id
            JOIN users u ON u.id = t.user_id
            WHERE s.id = ? AND u.status = 'active'
        ", [$studentId]);

        $count = 0;
        foreach ($teacherUsers as $t) {
            self::sendToUser((int)$t['id'], $title, $message, $type, $icon, $linkUrl);
            $count++;
        }

        if ($count === 0) {
            if (self::sendToStudentClassTeacher($studentId, $title, $message, $type, $icon, $linkUrl)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get unread notifications for a user
     */
    public static function getUnread(int $userId, int $limit = 10): array
    {
        return Database::fetchAll("
            SELECT * FROM notifications 
            WHERE user_id = ? AND is_read = 0
            ORDER BY created_at DESC 
            LIMIT ?
        ", [$userId, $limit]);
    }
}
