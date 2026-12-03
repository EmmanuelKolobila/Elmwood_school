<?php
/**
 * Teacher Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\AuditLogger;
use PDO;

class Teacher
{
    /**
     * Canonical teacher role definitions, scopes, and feature permissions
     */
    public static function getRoleDefinitions(): array
    {
        return [
            'principal' => [
                'label'       => 'Principal',
                'short'       => 'Principal',
                'scope'       => 'all',
                'badge_class' => 'bg-primary text-white',
                'description' => 'Full access to academic records and student academic work across all classes, report card approvals & publishing, and student pickup/drop-off oversight.',
                'features'    => ['attendance', 'movements', 'academic_records', 'assessments', 'report_cards', 'learning', 'approve_reports', 'publish_reports'],
            ],
            'primary_coordinator' => [
                'label'       => 'Primary Coordinator',
                'short'       => 'Primary Coordinator',
                'scope'       => 'primary',
                'badge_class' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                'description' => 'Access to academic records, assessments, report card review/approval, and pickup/drop-off for Primary students (Year 1 to Year 6).',
                'features'    => ['attendance', 'movements', 'academic_records', 'assessments', 'report_cards', 'learning', 'approve_reports'],
            ],
            'eyfs_head' => [
                'label'       => 'Head of Early Years Foundation (EYFS)',
                'short'       => 'Head of EYFS',
                'scope'       => 'eyfs',
                'badge_class' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                'description' => 'Access to academic records, assessments, report card review/approval, and pickup/drop-off for EYFS (Little Tots, Pre Nursery, Nursery 1, Nursery 2, Reception).',
                'features'    => ['attendance', 'movements', 'academic_records', 'assessments', 'report_cards', 'learning', 'approve_reports'],
            ],
            'lead_teacher' => [
                'label'       => 'Lead Teacher',
                'short'       => 'Lead Teacher',
                'scope'       => 'assigned',
                'badge_class' => 'badge-brand',
                'description' => 'Leads an assigned class: loads academic works, takes attendance, manages all exams/assessments, loads term report cards, and handles student pickup/drop-off.',
                'features'    => ['attendance', 'movements', 'academic_records', 'assessments', 'report_cards', 'learning'],
            ],
            'teaching_assistant' => [
                'label'       => 'Teaching / Learning Support Assistant',
                'short'       => 'Support Assistant',
                'scope'       => 'assigned',
                'badge_class' => 'bg-light text-dark border',
                'description' => 'Supports assigned class daily attendance and student morning drop-off & afternoon pickup operations.',
                'features'    => ['attendance', 'movements'],
            ],
        ];
    }

    /**
     * Map legacy role keys to the updated teacher role keys
     */
    public static function normalizeRole(?string $roleKey): string
    {
        return match ($roleKey) {
            'head_teacher'                    => 'principal',
            'class_teacher', 'subject_teacher'=> 'lead_teacher',
            'principal', 'primary_coordinator', 'eyfs_head', 'lead_teacher', 'teaching_assistant' => $roleKey,
            default                           => 'lead_teacher',
        };
    }

    /**
     * Get human-readable role label
     */
    public static function getRoleLabel(?string $roleKey): string
    {
        $norm = self::normalizeRole($roleKey);
        $defs = self::getRoleDefinitions();
        return $defs[$norm]['label'] ?? ucwords(str_replace('_', ' ', (string)$roleKey));
    }

    /**
     * Get primary role key for a user ID
     */
    public static function getPrimaryRoleForUser(int $userId): string
    {
        $raw = Database::fetchColumn("
            SELECT r.role_key
            FROM user_roles ur
            JOIN roles r ON r.id = ur.role_id
            WHERE ur.user_id = ?
            ORDER BY FIELD(r.role_key, 'subject_teacher', 'class_teacher', 'head_teacher', 'teaching_assistant', 'lead_teacher', 'eyfs_head', 'primary_coordinator', 'principal') DESC
            LIMIT 1
        ", [$userId]);

        return self::normalizeRole($raw ? (string)$raw : null);
    }

    /**
     * Check whether a role has access to a given portal feature
     */
    public static function canAccessFeature(?string $roleKey, string $feature): bool
    {
        $norm = self::normalizeRole($roleKey);
        $defs = self::getRoleDefinitions();
        return in_array($feature, $defs[$norm]['features'] ?? [], true);
    }

    /**
     * Get all classes within a teacher's role scope
     */
    public static function getScopedClasses(array $teacher, ?string $roleKey = null): array
    {
        $role = self::normalizeRole($roleKey ?? ($teacher['primary_role'] ?? null));
        $defs = self::getRoleDefinitions();
        $scope = $defs[$role]['scope'] ?? 'assigned';

        if ($scope === 'all') {
            return Database::fetchAll("
                SELECT c.id, c.name, c.nickname, c.room_number, c.department_id,
                       d.name as department_name, d.code as department_code,
                       1 as is_class_teacher
                FROM classes c
                JOIN departments d ON d.id = c.department_id
                WHERE c.is_active = 1
                ORDER BY c.sort_order ASC
            ");
        }

        if ($scope === 'primary') {
            return Database::fetchAll("
                SELECT c.id, c.name, c.nickname, c.room_number, c.department_id,
                       d.name as department_name, d.code as department_code,
                       1 as is_class_teacher
                FROM classes c
                JOIN departments d ON d.id = c.department_id
                WHERE c.is_active = 1 AND d.code = 'PRIMARY'
                ORDER BY c.sort_order ASC
            ");
        }

        if ($scope === 'eyfs') {
            return Database::fetchAll("
                SELECT c.id, c.name, c.nickname, c.room_number, c.department_id,
                       d.name as department_name, d.code as department_code,
                       1 as is_class_teacher
                FROM classes c
                JOIN departments d ON d.id = c.department_id
                WHERE c.is_active = 1 AND d.code = 'EYFS'
                ORDER BY c.sort_order ASC
            ");
        }

        // Assigned class scope (lead_teacher / teaching_assistant)
        $teacherId = (int)($teacher['id'] ?? 0);
        $assignedClassId = (int)($teacher['assigned_class_id'] ?? 0);

        $rows = Database::fetchAll("
            SELECT DISTINCT c.id, c.name, c.nickname, c.room_number, c.department_id,
                   d.name as department_name, d.code as department_code,
                   COALESCE(MAX(ts.is_class_teacher), 0) as is_class_teacher
            FROM classes c
            JOIN departments d ON d.id = c.department_id
            LEFT JOIN teacher_subjects ts ON ts.class_id = c.id AND ts.teacher_id = ?
            WHERE c.is_active = 1 AND (ts.teacher_id = ? OR c.id = ?)
            GROUP BY c.id, c.name, c.nickname, c.room_number, c.department_id, d.name, d.code, c.sort_order
            ORDER BY c.sort_order ASC
        ", [$teacherId, $teacherId, $assignedClassId]);

        return $rows;
    }

    /**
     * Get scoped class + subject combinations for assessments/learning forms
     */
    public static function getScopedClassSubjects(array $teacher, ?string $roleKey = null): array
    {
        $role = self::normalizeRole($roleKey ?? ($teacher['primary_role'] ?? null));
        $defs = self::getRoleDefinitions();
        $scope = $defs[$role]['scope'] ?? 'assigned';

        if ($scope === 'assigned') {
            $assignments = self::getAssignments((int)$teacher['id']);
            if (!empty($assignments)) {
                return $assignments;
            }
            $classes = self::getScopedClasses($teacher, $role);
            $subjects = Database::fetchAll("SELECT id as subject_id, name as subject_name, code as subject_code FROM subjects WHERE is_active = 1 ORDER BY name ASC");
            $list = [];
            foreach ($classes as $c) {
                foreach ($subjects as $s) {
                    $list[] = [
                        'class_id'       => $c['id'],
                        'class_name'     => $c['name'],
                        'class_nickname' => $c['nickname'],
                        'subject_id'     => $s['subject_id'],
                        'subject_name'   => $s['subject_name'],
                        'subject_code'   => $s['subject_code'],
                    ];
                }
            }
            return $list;
        }

        $whereDept = match ($scope) {
            'primary' => "AND d.code = 'PRIMARY'",
            'eyfs'    => "AND d.code = 'EYFS'",
            default   => '',
        };

        return Database::fetchAll("
            SELECT c.id as class_id, c.name as class_name, c.nickname as class_nickname,
                   s.id as subject_id, s.name as subject_name, s.code as subject_code
            FROM classes c
            JOIN departments d ON d.id = c.department_id
            CROSS JOIN subjects s
            WHERE c.is_active = 1 AND s.is_active = 1 {$whereDept}
            ORDER BY c.sort_order ASC, s.name ASC
        ");
    }

    /**
     * Auto-generate Teacher Staff ID (e.g. EIS-T001)
     */
    public static function generateStaffId(): string
    {
        $sql = "SELECT staff_id FROM teachers WHERE staff_id LIKE 'EIS-T%' ORDER BY id DESC LIMIT 1";
        $lastId = Database::fetchColumn($sql);

        $nextNum = 1;
        if ($lastId && preg_match('/EIS-T(\d+)/', (string)$lastId, $matches)) {
            $nextNum = (int)$matches[1] + 1;
        }

        do {
            $candidate = sprintf("EIS-T%03d", $nextNum);
            $exists = (int)Database::fetchColumn("SELECT COUNT(*) FROM teachers WHERE staff_id = ?", [$candidate]);
            if ($exists > 0) {
                $nextNum++;
            } else {
                return $candidate;
            }
        } while (true);
    }

    /**
     * Fetch all teachers with department and assignment counts
     */
    public static function all(string $search = ''): array
    {
        $sql = "
            SELECT t.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status,
                   d.name as department_name, d.code as department_code,
                   ac.name as assigned_class_name, ac.nickname as assigned_class_nickname,
                   (SELECT r.role_key FROM user_roles ur JOIN roles r ON r.id = ur.role_id WHERE ur.user_id = u.id LIMIT 1) as primary_role,
                   (SELECT COUNT(*) FROM teacher_subjects ts WHERE ts.teacher_id = t.id) as subjects_count
            FROM teachers t
            JOIN users u ON u.id = t.user_id
            LEFT JOIN departments d ON d.id = t.department_id
            LEFT JOIN classes ac ON ac.id = t.assigned_class_id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR t.staff_id LIKE ? OR CONCAT(u.first_name, ' ', u.last_name) LIKE ?)";
            $term = '%' . trim($search) . '%';
            $params = [$term, $term, $term, $term, $term];
        }

        $sql .= " ORDER BY u.first_name ASC, u.last_name ASC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Find teacher by Teacher ID
     */
    public static function find(int $id): ?array
    {
        $teacher = Database::fetchOne("
            SELECT t.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status,
                   d.name as department_name, d.code as department_code,
                   ac.name as assigned_class_name, ac.nickname as assigned_class_nickname,
                   (SELECT r.role_key FROM user_roles ur JOIN roles r ON r.id = ur.role_id WHERE ur.user_id = u.id LIMIT 1) as primary_role
            FROM teachers t
            JOIN users u ON u.id = t.user_id
            LEFT JOIN departments d ON d.id = t.department_id
            LEFT JOIN classes ac ON ac.id = t.assigned_class_id
            WHERE t.id = ?
        ", [$id]);

        if ($teacher) {
            $teacher['assignments'] = self::getAssignments($id);
        }

        return $teacher;
    }

    /**
     * Find teacher by linked User ID
     */
    public static function findByUserId(int $userId): ?array
    {
        $teacher = Database::fetchOne("
            SELECT t.*, u.username, u.email, u.first_name, u.last_name, u.phone, u.avatar, u.status as account_status,
                   d.name as department_name, d.code as department_code,
                   ac.name as assigned_class_name, ac.nickname as assigned_class_nickname,
                   (SELECT r.role_key FROM user_roles ur JOIN roles r ON r.id = ur.role_id WHERE ur.user_id = u.id LIMIT 1) as primary_role
            FROM teachers t
            JOIN users u ON u.id = t.user_id
            LEFT JOIN departments d ON d.id = t.department_id
            LEFT JOIN classes ac ON ac.id = t.assigned_class_id
            WHERE t.user_id = ?
        ", [$userId]);

        if ($teacher) {
            $teacher['assignments'] = self::getAssignments((int)$teacher['id']);
        }

        return $teacher;
    }

    /**
     * Resolve role ID by role_key
     */
    private static function resolveRoleId(string $roleKey): int
    {
        $id = Database::fetchColumn("SELECT id FROM roles WHERE role_key = ? LIMIT 1", [$roleKey]);
        if ($id) {
            return (int)$id;
        }
        $fallback = Database::fetchColumn("SELECT id FROM roles WHERE role_key IN ('lead_teacher', 'class_teacher') LIMIT 1");
        return $fallback ? (int)$fallback : 3;
    }

    /**
     * Sync default subject assignments when a Lead Teacher or Support Assistant is assigned to a class
     */
    public static function syncPrimaryClassAssignment(int $teacherId, ?int $classId, string $roleKey): void
    {
        if (!$classId || $classId <= 0) {
            return;
        }

        $norm = self::normalizeRole($roleKey);
        if (!in_array($norm, ['lead_teacher', 'teaching_assistant'], true)) {
            return;
        }

        $yearId = (int)(Database::fetchColumn("SELECT id FROM academic_years WHERE is_current = 1 LIMIT 1") ?: 1);
        $subjects = Database::fetchAll("SELECT id FROM subjects WHERE is_active = 1 ORDER BY id ASC");
        $isClassTeacher = ($norm === 'lead_teacher') ? 1 : 0;

        foreach ($subjects as $sub) {
            Database::query("
                INSERT INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE is_class_teacher = VALUES(is_class_teacher)
            ", [$teacherId, (int)$sub['id'], $classId, $yearId, $isClassTeacher]);
        }
    }

    /**
     * Create new teacher and login account
     */
    public static function create(array $userData, array $teacherData, string $roleKey = 'lead_teacher'): int
    {
        $db = Database::getConnection();

        $staffId = !empty($teacherData['staff_id']) ? $teacherData['staff_id'] : self::generateStaffId();
        $username = !empty($userData['username']) ? $userData['username'] : strtolower($staffId);
        $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);

        // 1. Insert user
        $userSql = "
            INSERT INTO users (username, email, password_hash, first_name, last_name, phone, avatar, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        $stmt = $db->prepare($userSql);
        $stmt->execute([
            $username,
            $userData['email'],
            $passwordHash,
            $userData['first_name'],
            $userData['last_name'],
            $userData['phone'] ?? null,
            $userData['avatar'] ?? null,
            $userData['status'] ?? 'active',
        ]);
        $userId = (int)$db->lastInsertId();

        // 2. Assign role
        $roleId = self::resolveRoleId($roleKey);
        Database::query("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)", [$userId, $roleId]);

        // Derive department_id from assigned class if not explicitly set
        $assignedClassId = !empty($teacherData['assigned_class_id']) ? (int)$teacherData['assigned_class_id'] : null;
        $departmentId = !empty($teacherData['department_id']) ? (int)$teacherData['department_id'] : null;
        if (!$departmentId && $assignedClassId) {
            $deptFromClass = Database::fetchColumn("SELECT department_id FROM classes WHERE id = ?", [$assignedClassId]);
            if ($deptFromClass) {
                $departmentId = (int)$deptFromClass;
            }
        }

        // 3. Insert teacher
        $teacherSql = "
            INSERT INTO teachers (user_id, staff_id, department_id, assigned_class_id, qualification, specialization, hire_date, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        Database::query($teacherSql, [
            $userId,
            $staffId,
            $departmentId,
            $assignedClassId,
            $teacherData['qualification'] ?? null,
            $teacherData['specialization'] ?? null,
            $teacherData['hire_date'],
            $teacherData['status'] ?? 'Active',
        ]);
        $teacherId = (int)$db->lastInsertId();

        if ($assignedClassId) {
            self::syncPrimaryClassAssignment($teacherId, $assignedClassId, $roleKey);
        }

        AuditLogger::log(null, 'super_admin', 'create_teacher', 'teachers', (string)$teacherId, null, [
            'staff_id' => $staffId,
            'role'     => $roleKey,
            'name'     => $userData['first_name'] . ' ' . $userData['last_name']
        ]);

        return $teacherId;
    }

    /**
     * Update teacher profile and user account
     */
    public static function update(int $id, array $userData, array $teacherData, ?string $roleKey = null): bool
    {
        $teacher = Database::fetchOne("SELECT user_id, assigned_class_id FROM teachers WHERE id = ?", [$id]);
        if (!$teacher) return false;

        $userId = (int)$teacher['user_id'];

        // Update user
        $userSql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, status = ?";
        $params = [
            $userData['first_name'],
            $userData['last_name'],
            $userData['email'],
            $userData['phone'] ?? null,
            $userData['status'] ?? 'active',
        ];

        if (!empty($userData['password'])) {
            $userSql .= ", password_hash = ?";
            $params[] = password_hash($userData['password'], PASSWORD_DEFAULT);
        }

        if (!empty($userData['avatar'])) {
            $userSql .= ", avatar = ?";
            $params[] = $userData['avatar'];
        }

        $userSql .= " WHERE id = ?";
        $params[] = $userId;
        Database::query($userSql, $params);

        // Update role if supplied
        $effectiveRole = $roleKey ?: self::getPrimaryRoleForUser($userId);
        if ($roleKey) {
            $roleId = self::resolveRoleId($roleKey);
            $hasRoleRow = Database::fetchColumn("SELECT COUNT(*) FROM user_roles WHERE user_id = ?", [$userId]);
            if ((int)$hasRoleRow > 0) {
                Database::query("UPDATE user_roles SET role_id = ? WHERE user_id = ?", [$roleId, $userId]);
            } else {
                Database::query("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)", [$userId, $roleId]);
            }
        }

        $assignedClassId = !empty($teacherData['assigned_class_id']) ? (int)$teacherData['assigned_class_id'] : null;
        if (!in_array(self::normalizeRole($effectiveRole), ['lead_teacher', 'teaching_assistant'], true)) {
            $assignedClassId = null;
        }

        $departmentId = !empty($teacherData['department_id']) ? (int)$teacherData['department_id'] : null;
        if (!$departmentId && $assignedClassId) {
            $deptFromClass = Database::fetchColumn("SELECT department_id FROM classes WHERE id = ?", [$assignedClassId]);
            if ($deptFromClass) {
                $departmentId = (int)$deptFromClass;
            }
        }

        // Update teacher profile
        $teacherSql = "
            UPDATE teachers SET department_id = ?, assigned_class_id = ?, qualification = ?, specialization = ?, hire_date = ?, status = ?
            WHERE id = ?
        ";
        Database::query($teacherSql, [
            $departmentId,
            $assignedClassId,
            $teacherData['qualification'] ?? null,
            $teacherData['specialization'] ?? null,
            $teacherData['hire_date'],
            $teacherData['status'] ?? 'Active',
            $id,
        ]);

        if ($assignedClassId && (int)$teacher['assigned_class_id'] !== $assignedClassId) {
            if (!empty($teacher['assigned_class_id'])) {
                Database::query(
                    "DELETE FROM teacher_subjects WHERE teacher_id = ? AND class_id = ?",
                    [$id, (int)$teacher['assigned_class_id']]
                );
            }
            self::syncPrimaryClassAssignment($id, $assignedClassId, $effectiveRole);
        }

        return true;
    }

    /**
     * Get subject & class assignments for teacher
     */
    public static function getAssignments(int $teacherId, ?int $academicYearId = null): array
    {
        $sql = "
            SELECT ts.*, s.name as subject_name, s.code as subject_code,
                   c.name as class_name, c.nickname as class_nickname,
                   y.name as year_name
            FROM teacher_subjects ts
            JOIN subjects s ON s.id = ts.subject_id
            JOIN classes c ON c.id = ts.class_id
            JOIN academic_years y ON y.id = ts.academic_year_id
            WHERE ts.teacher_id = ?
        ";
        $params = [$teacherId];

        if ($academicYearId) {
            $sql .= " AND ts.academic_year_id = ?";
            $params[] = $academicYearId;
        }

        $sql .= " ORDER BY c.sort_order ASC, s.name ASC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Assign teacher to subject and class
     */
    public static function assignSubject(int $teacherId, int $subjectId, int $classId, int $academicYearId, bool $isClassTeacher = false): bool
    {
        $sql = "
            INSERT INTO teacher_subjects (teacher_id, subject_id, class_id, academic_year_id, is_class_teacher)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE is_class_teacher = VALUES(is_class_teacher)
        ";
        Database::query($sql, [
            $teacherId,
            $subjectId,
            $classId,
            $academicYearId,
            $isClassTeacher ? 1 : 0
        ]);
        return true;
    }

    /**
     * Remove subject/class assignment
     */
    public static function removeAssignment(int $assignmentId): bool
    {
        Database::query("DELETE FROM teacher_subjects WHERE id = ?", [$assignmentId]);
        return true;
    }
}
