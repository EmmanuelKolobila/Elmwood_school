<?php
/**
 * Assessment Structure & Weighted Component Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class AssessmentStructure
{
    /**
     * List all assessment structures with filters and component counts
     */
    public static function all(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['academic_year_id'])) {
            $where[] = 's.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 's.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['scope_level'])) {
            $where[] = 's.scope_level = ?';
            $params[] = $filters['scope_level'];
        }

        $whereSql = implode(' AND ', $where);

        $rows = Database::fetchAll("
            SELECT s.*,
                   y.name as year_name,
                   t.name as term_name,
                   d.name as department_name,
                   c.name as class_name, c.nickname as class_nickname,
                   sub.name as subject_name, sub.code as subject_code,
                   (SELECT COUNT(*) FROM assessment_components ac WHERE ac.structure_id = s.id AND ac.is_active = 1) as components_count
            FROM assessment_structures s
            JOIN academic_years y ON y.id = s.academic_year_id
            JOIN academic_terms t ON t.id = s.term_id
            LEFT JOIN departments d ON d.id = s.department_id
            LEFT JOIN classes c ON c.id = s.class_id
            LEFT JOIN subjects sub ON sub.id = s.subject_id
            WHERE {$whereSql}
            ORDER BY s.is_active DESC, s.is_published DESC,
                     FIELD(s.scope_level, 'class_subject', 'subject', 'class', 'department', 'global'),
                     s.id DESC
        ", $params);

        foreach ($rows as &$r) {
            $r['components'] = self::getComponents((int)$r['id']);
        }

        return $rows;
    }

    /**
     * Find single structure with its ordered components
     */
    public static function find(int $id): ?array
    {
        $row = Database::fetchOne("
            SELECT s.*,
                   y.name as year_name,
                   t.name as term_name,
                   d.name as department_name,
                   c.name as class_name, c.nickname as class_nickname,
                   sub.name as subject_name, sub.code as subject_code
            FROM assessment_structures s
            JOIN academic_years y ON y.id = s.academic_year_id
            JOIN academic_terms t ON t.id = s.term_id
            LEFT JOIN departments d ON d.id = s.department_id
            LEFT JOIN classes c ON c.id = s.class_id
            LEFT JOIN subjects sub ON sub.id = s.subject_id
            WHERE s.id = ?
        ", [$id]);

        if ($row) {
            $row['components'] = self::getComponents($id);
        }

        return $row;
    }

    /**
     * Get components of a structure
     */
    public static function getComponents(int $structureId, bool $activeOnly = false): array
    {
        $sql = "SELECT * FROM assessment_components WHERE structure_id = ?";
        if ($activeOnly) {
            $sql .= " AND is_active = 1 AND include_in_final = 1";
        }
        $sql .= " ORDER BY display_order ASC, id ASC";
        return Database::fetchAll($sql, [$structureId]);
    }

    /**
     * Resolve most specific active/published structure for a (class, subject, year, term)
     * Priority: class_subject -> subject -> class -> department -> global -> any active fallback
     */
    public static function resolveForContext(int $classId, int $subjectId, int $yearId, int $termId): ?array
    {
        $class = SchoolClass::find($classId);
        $deptId = $class ? (int)$class['department_id'] : 0;

        $candidates = [
            ["s.scope_level = 'class_subject' AND s.class_id = ? AND s.subject_id = ?", [$classId, $subjectId]],
            ["s.scope_level = 'subject' AND s.subject_id = ?", [$subjectId]],
            ["s.scope_level = 'class' AND s.class_id = ?", [$classId]],
            ["s.scope_level = 'department' AND s.department_id = ?", [$deptId]],
            ["s.scope_level = 'global'", []],
        ];

        foreach ($candidates as [$cond, $extraParams]) {
            $params = array_merge([$yearId, $termId], $extraParams);
            $found = Database::fetchOne("
                SELECT s.id
                FROM assessment_structures s
                WHERE s.academic_year_id = ? AND s.term_id = ?
                  AND s.is_active = 1 AND s.is_published = 1
                  AND {$cond}
                ORDER BY s.id DESC
                LIMIT 1
            ", $params);
            if ($found) {
                return self::find((int)$found['id']);
            }
        }

        // Fallback to default active published global structure regardless of year/term
        $fallback = Database::fetchOne("
            SELECT id FROM assessment_structures
            WHERE is_active = 1 AND is_published = 1
            ORDER BY FIELD(scope_level, 'global', 'department', 'class', 'subject', 'class_subject'), id ASC
            LIMIT 1
        ");

        return $fallback ? self::find((int)$fallback['id']) : null;
    }

    /**
     * Create a new assessment structure (draft until components reach 100% and admin publishes/activates)
     */
    public static function create(array $data, ?int $userId = null): int
    {
        $scope = $data['scope_level'] ?? 'global';
        $deptId = in_array($scope, ['department'], true) && !empty($data['department_id']) ? (int)$data['department_id'] : null;
        $classId = in_array($scope, ['class', 'class_subject'], true) && !empty($data['class_id']) ? (int)$data['class_id'] : null;
        $subjectId = in_array($scope, ['subject', 'class_subject'], true) && !empty($data['subject_id']) ? (int)$data['subject_id'] : null;

        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO assessment_structures
            (name, description, academic_year_id, term_id, scope_level, department_id, class_id, subject_id, total_weight, is_active, is_published, created_by, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0.00, 0, 0, ?, NOW(), NOW())
        ");
        $stmt->execute([
            trim($data['name']),
            !empty($data['description']) ? trim($data['description']) : null,
            (int)$data['academic_year_id'],
            (int)$data['term_id'],
            $scope,
            $deptId,
            $classId,
            $subjectId,
            $userId,
        ]);

        $id = (int)$db->lastInsertId();

        // Optionally copy default components from template
        if (!empty($data['copy_from_id'])) {
            $srcComps = self::getComponents((int)$data['copy_from_id']);
            foreach ($srcComps as $c) {
                self::addComponent($id, $c);
            }
        }

        AcademicAuditLog::record('assessment_structure_created', 'assessment_structure', (string)$id, [
            'academic_year_id' => (int)$data['academic_year_id'],
            'term_id'          => (int)$data['term_id'],
            'class_id'         => $classId,
            'subject_id'       => $subjectId,
            'new_value'        => $data,
        ]);

        return $id;
    }

    /**
     * Add or update component inside a structure and recalculate total weight
     */
    public static function addComponent(int $structureId, array $data): array
    {
        $name = trim((string)($data['name'] ?? ''));
        $weight = round((float)($data['weight_percentage'] ?? 0), 2);
        $maxRaw = round((float)($data['max_raw_mark'] ?? 0), 2);
        $minRaw = round((float)($data['min_raw_mark'] ?? 0), 2);

        if ($name === '') {
            return ['success' => false, 'message' => 'Component name is required.'];
        }
        if ($weight < 0 || $weight > 100) {
            return ['success' => false, 'message' => 'Weight percentage must be between 0 and 100.'];
        }
        if ($maxRaw <= 0) {
            return ['success' => false, 'message' => 'Maximum raw mark must be greater than zero.'];
        }
        if ($minRaw < 0 || $minRaw >= $maxRaw) {
            return ['success' => false, 'message' => 'Minimum raw mark cannot be negative or greater than/equal to max mark.'];
        }

        $compId = !empty($data['id']) ? (int)$data['id'] : 0;
        $dup = Database::fetchOne(
            "SELECT id FROM assessment_components WHERE structure_id = ? AND LOWER(name) = LOWER(?) AND id != ?",
            [$structureId, $name, $compId]
        );
        if ($dup) {
            return ['success' => false, 'message' => "A component named '{$name}' already exists in this structure."];
        }

        $code = !empty($data['code']) ? strtoupper(trim((string)$data['code'])) : strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 5));
        $order = isset($data['display_order']) ? (int)$data['display_order'] : ((int)Database::fetchColumn("SELECT COALESCE(MAX(display_order), 0) FROM assessment_components WHERE structure_id = ?", [$structureId]) + 1);
        $include = isset($data['include_in_final']) ? (int)$data['include_in_final'] : 1;
        $isActive = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        $compulsory = isset($data['is_compulsory']) ? (int)$data['is_compulsory'] : 1;
        $allowDec = isset($data['allow_decimal']) ? (int)$data['allow_decimal'] : 1;

        if ($compId > 0) {
            Database::query("
                UPDATE assessment_components
                SET name = ?, code = ?, description = ?, weight_percentage = ?, max_raw_mark = ?,
                    min_raw_mark = ?, allow_decimal = ?, is_compulsory = ?, include_in_final = ?,
                    display_order = ?, is_active = ?, updated_at = NOW()
                WHERE id = ? AND structure_id = ?
            ", [
                $name, $code, !empty($data['description']) ? trim((string)$data['description']) : null,
                $weight, $maxRaw, $minRaw, $allowDec, $compulsory, $include, $order, $isActive,
                $compId, $structureId
            ]);
        } else {
            Database::query("
                INSERT INTO assessment_components
                (structure_id, name, code, description, weight_percentage, max_raw_mark, min_raw_mark,
                 allow_decimal, is_compulsory, include_in_final, display_order, is_active, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ", [
                $structureId, $name, $code, !empty($data['description']) ? trim((string)$data['description']) : null,
                $weight, $maxRaw, $minRaw, $allowDec, $compulsory, $include, $order, $isActive
            ]);
            $compId = (int)Database::lastInsertId();
        }

        $totalWeight = self::recalculateTotalWeight($structureId);
        AcademicAuditLog::record('assessment_component_saved', 'assessment_structure', (string)$structureId, [
            'new_value' => ['component' => $name, 'weight' => $weight, 'max_raw_mark' => $maxRaw, 'total_weight' => $totalWeight],
        ]);

        return ['success' => true, 'component_id' => $compId, 'total_weight' => $totalWeight];
    }

    /**
     * Remove a component from a draft/unpublished structure
     */
    public static function removeComponent(int $structureId, int $componentId): array
    {
        $used = (int)Database::fetchColumn("SELECT COUNT(*) FROM student_assessment_scores WHERE component_id = ?", [$componentId]);
        if ($used > 0) {
            // Soft-deactivate instead of deleting to protect existing score records
            Database::query("UPDATE assessment_components SET is_active = 0, include_in_final = 0 WHERE id = ? AND structure_id = ?", [$componentId, $structureId]);
        } else {
            Database::query("DELETE FROM assessment_components WHERE id = ? AND structure_id = ?", [$componentId, $structureId]);
        }

        $totalWeight = self::recalculateTotalWeight($structureId);
        return ['success' => true, 'total_weight' => $totalWeight];
    }

    /**
     * Recalculate sum of weights of active components included in final result
     */
    public static function recalculateTotalWeight(int $structureId): float
    {
        $sum = (float)Database::fetchColumn("
            SELECT COALESCE(SUM(weight_percentage), 0.00)
            FROM assessment_components
            WHERE structure_id = ? AND is_active = 1 AND include_in_final = 1
        ", [$structureId]);

        $sum = round($sum, 2);
        // If weight no longer equals 100%, automatically mark inactive/unpublished to prevent invalid calculations
        if (abs($sum - 100.00) > 0.01) {
            Database::query("UPDATE assessment_structures SET total_weight = ?, is_active = 0, is_published = 0, updated_at = NOW() WHERE id = ?", [$sum, $structureId]);
        } else {
            Database::query("UPDATE assessment_structures SET total_weight = ?, updated_at = NOW() WHERE id = ?", [$sum, $structureId]);
        }

        return $sum;
    }

    /**
     * Publish & activate an assessment structure — strictly validates total weight === 100%
     */
    public static function activateAndPublish(int $structureId): array
    {
        $struct = self::find($structureId);
        if (!$struct) {
            return ['success' => false, 'message' => 'Assessment structure not found.'];
        }

        $activeComps = array_filter($struct['components'], fn($c) => (int)$c['is_active'] === 1 && (int)$c['include_in_final'] === 1);
        if (empty($activeComps)) {
            return ['success' => false, 'message' => 'Add at least one active assessment component before activating.'];
        }

        $totalWeight = self::recalculateTotalWeight($structureId);
        if (abs($totalWeight - 100.00) > 0.01) {
            return [
                'success' => false,
                'message' => "Cannot activate: Total active weight is {$totalWeight}%. Total assessment weight must equal exactly 100%."
            ];
        }

        Database::query("UPDATE assessment_structures SET is_active = 1, is_published = 1, updated_at = NOW() WHERE id = ?", [$structureId]);

        AcademicAuditLog::record('assessment_structure_activated', 'assessment_structure', (string)$structureId, [
            'academic_year_id' => (int)$struct['academic_year_id'],
            'term_id'          => (int)$struct['term_id'],
            'class_id'         => $struct['class_id'] ? (int)$struct['class_id'] : null,
            'subject_id'       => $struct['subject_id'] ? (int)$struct['subject_id'] : null,
            'new_value'        => ['total_weight' => $totalWeight, 'status' => 'active_published'],
        ]);

        return ['success' => true, 'message' => 'Assessment structure verified (100% weight) and published!'];
    }

    /**
     * Exact formula: Weighted Contribution = (Student Raw Score / Maximum Raw Score) * Component Weight
     */
    public static function calculateWeightedContribution(float $rawScore, float $maxRawMark, float $weightPercentage): float
    {
        if ($maxRawMark <= 0) {
            return 0.00;
        }
        $contribution = ($rawScore / $maxRawMark) * $weightPercentage;
        return round($contribution, 2);
    }

    /**
     * Preview score breakdown for a sample or submitted raw score map
     */
    public static function simulateCalculation(int $structureId, array $rawScoresByCompId): array
    {
        $components = self::getComponents($structureId, true);
        $breakdown = [];
        $totalWeighted = 0.00;

        foreach ($components as $comp) {
            $cid = (int)$comp['id'];
            $raw = isset($rawScoresByCompId[$cid]) && $rawScoresByCompId[$cid] !== ''
                ? (float)$rawScoresByCompId[$cid]
                : 0.00;
            $maxRaw = (float)$comp['max_raw_mark'];
            $weight = (float)$comp['weight_percentage'];
            $weighted = self::calculateWeightedContribution($raw, $maxRaw, $weight);
            $totalWeighted += $weighted;

            $breakdown[] = [
                'component_id'      => $cid,
                'name'              => $comp['name'],
                'raw_score'         => $raw,
                'max_raw_mark'      => $maxRaw,
                'weight_percentage' => $weight,
                'weighted_score'    => $weighted,
            ];
        }

        $totalWeighted = round($totalWeighted, 2);
        $gradeInfo = GradingScale::getGradeForScore($totalWeighted);

        return [
            'breakdown'   => $breakdown,
            'total_score' => $totalWeighted,
            'grade'       => $gradeInfo['grade'],
            'remark'      => $gradeInfo['description'],
        ];
    }
}
