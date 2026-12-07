<?php
/**
 * Grading Scale & Band Set Model
 * Supports department-specific scales, overlap validation, and historical snapshot preservation
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class GradingScale
{
    /**
     * Fetch active grading bands (optionally for a specific scale set or department)
     */
    public static function all(?int $scaleSetId = null): array
    {
        if ($scaleSetId) {
            return Database::fetchAll(
                "SELECT * FROM grading_scales WHERE scale_set_id = ? AND is_active = 1 ORDER BY min_score DESC, max_score DESC",
                [$scaleSetId]
            );
        }

        // Default scale set
        $defaultSetId = (int)Database::fetchColumn("SELECT id FROM grading_scale_sets WHERE is_default = 1 AND is_active = 1 LIMIT 1");
        if ($defaultSetId > 0) {
            return Database::fetchAll(
                "SELECT * FROM grading_scales WHERE scale_set_id = ? AND is_active = 1 ORDER BY min_score DESC, max_score DESC",
                [$defaultSetId]
            );
        }

        return Database::fetchAll("SELECT * FROM grading_scales WHERE is_active = 1 ORDER BY min_score DESC");
    }

    /**
     * List all grading scale sets with bands
     */
    public static function getAllSets(): array
    {
        $sets = Database::fetchAll("
            SELECT gs.*, d.name as department_name
            FROM grading_scale_sets gs
            LEFT JOIN departments d ON d.id = gs.department_id
            ORDER BY gs.is_default DESC, gs.id ASC
        ");

        foreach ($sets as &$s) {
            $s['bands'] = Database::fetchAll(
                "SELECT * FROM grading_scales WHERE scale_set_id = ? ORDER BY min_score DESC",
                [(int)$s['id']]
            );
        }

        return $sets;
    }

    /**
     * Resolve appropriate scale set for a class/department
     */
    public static function resolveSetForClass(int $classId): array
    {
        $class = SchoolClass::find($classId);
        $deptId = $class ? (int)$class['department_id'] : 0;

        if ($deptId > 0) {
            $deptSet = Database::fetchOne(
                "SELECT * FROM grading_scale_sets WHERE department_id = ? AND is_active = 1 ORDER BY id DESC LIMIT 1",
                [$deptId]
            );
            if ($deptSet) {
                $deptSet['bands'] = self::all((int)$deptSet['id']);
                return $deptSet;
            }
        }

        $defaultSet = Database::fetchOne("SELECT * FROM grading_scale_sets WHERE is_default = 1 AND is_active = 1 LIMIT 1");
        if ($defaultSet) {
            $defaultSet['bands'] = self::all((int)$defaultSet['id']);
            return $defaultSet;
        }

        return ['id' => 1, 'name' => 'Standard Grading Scale', 'bands' => self::all()];
    }

    /**
     * Compute grade, grade point and description for a score using active scale or provided snapshot
     */
    public static function getGradeForScore(float $score, ?int $scaleSetId = null, ?array $snapshotBands = null): array
    {
        $score = round($score, 2);
        $scales = $snapshotBands ?? self::all($scaleSetId);

        // Sort descending by min_score for clean matching
        usort($scales, fn($a, $b) => (float)$b['min_score'] <=> (float)$a['min_score']);

        foreach ($scales as $s) {
            if ($score >= (float)$s['min_score'] && $score <= (float)$s['max_score']) {
                return $s;
            }
        }

        // Tolerance fallback for decimal boundary gaps like 79.995 -> 80 or > 100
        if ($score > 100 && !empty($scales)) {
            return $scales[0];
        }
        foreach ($scales as $s) {
            if ($score >= (float)$s['min_score']) {
                return $s;
            }
        }

        return !empty($scales) ? end($scales) : ['grade' => 'F', 'grade_point' => 0.0, 'description' => 'Needs Improvement'];
    }

    /**
     * Create a new grading scale set
     */
    public static function createSet(array $data, ?int $userId = null): int
    {
        $isDefault = !empty($data['is_default']) ? 1 : 0;
        if ($isDefault) {
            Database::query("UPDATE grading_scale_sets SET is_default = 0");
        }

        Database::query("
            INSERT INTO grading_scale_sets (name, department_id, description, is_default, is_active, created_by, created_at, updated_at)
            VALUES (?, ?, ?, ?, 1, ?, NOW(), NOW())
        ", [
            trim($data['name']),
            !empty($data['department_id']) ? (int)$data['department_id'] : null,
            !empty($data['description']) ? trim($data['description']) : null,
            $isDefault,
            $userId,
        ]);

        $setId = (int)Database::lastInsertId();
        AcademicAuditLog::record('grading_scale_set_created', 'grading_scale_set', (string)$setId, ['new_value' => $data]);
        return $setId;
    }

    /**
     * Validate and save grading band (prevents overlapping ranges inside same scale_set_id)
     */
    public static function saveBand(array $data): array
    {
        $bandId = !empty($data['id']) ? (int)$data['id'] : 0;
        $setId = !empty($data['scale_set_id']) ? (int)$data['scale_set_id'] : 1;
        $grade = trim((string)($data['grade'] ?? ''));
        $minScore = round((float)($data['min_score'] ?? 0), 2);
        $maxScore = round((float)($data['max_score'] ?? 0), 2);
        $gradePoint = round((float)($data['grade_point'] ?? 0), 2);
        $desc = trim((string)($data['description'] ?? ''));

        if ($grade === '' || $desc === '') {
            return ['success' => false, 'message' => 'Grade letter/label and remark description are required.'];
        }
        if ($minScore < 0 || $maxScore > 100 || $minScore > $maxScore) {
            return ['success' => false, 'message' => 'Score range must satisfy 0 <= Min Score <= Max Score <= 100.'];
        }

        // Prevent overlapping grading ranges in the same scale set
        $existing = Database::fetchAll(
            "SELECT * FROM grading_scales WHERE scale_set_id = ? AND is_active = 1 AND id != ?",
            [$setId, $bandId]
        );
        foreach ($existing as $ex) {
            $exMin = (float)$ex['min_score'];
            $exMax = (float)$ex['max_score'];
            if ($minScore <= $exMax && $maxScore >= $exMin) {
                return [
                    'success' => false,
                    'message' => "Range {$minScore}-{$maxScore} overlaps with existing band {$ex['grade']} ({$exMin}-{$exMax})."
                ];
            }
        }

        if ($bandId > 0) {
            Database::query("
                UPDATE grading_scales
                SET grade = ?, min_score = ?, max_score = ?, grade_point = ?, description = ?, is_active = 1
                WHERE id = ? AND scale_set_id = ?
            ", [$grade, $minScore, $maxScore, $gradePoint, $desc, $bandId, $setId]);
        } else {
            Database::query("
                INSERT INTO grading_scales (scale_set_id, grade, min_score, max_score, grade_point, description, is_active, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 1, NOW())
            ", [$setId, $grade, $minScore, $maxScore, $gradePoint, $desc]);
            $bandId = (int)Database::lastInsertId();
        }

        AcademicAuditLog::record('grading_band_saved', 'grading_scale', (string)$bandId, [
            'new_value' => ['scale_set_id' => $setId, 'grade' => $grade, 'min' => $minScore, 'max' => $maxScore, 'remark' => $desc],
        ]);

        return ['success' => true, 'id' => $bandId, 'coverage' => self::checkCoverage($setId)];
    }

    /**
     * Delete a grading band
     */
    public static function deleteBand(int $bandId): bool
    {
        $old = Database::fetchOne("SELECT * FROM grading_scales WHERE id = ?", [$bandId]);
        if (!$old) {
            return false;
        }
        Database::query("DELETE FROM grading_scales WHERE id = ?", [$bandId]);
        AcademicAuditLog::record('grading_band_deleted', 'grading_scale', (string)$bandId, ['previous_value' => $old]);
        return true;
    }

    /**
     * Check whether bands cover 0.00 to 100.00 without gaps
     */
    public static function checkCoverage(int $setId): array
    {
        $bands = Database::fetchAll(
            "SELECT * FROM grading_scales WHERE scale_set_id = ? AND is_active = 1 ORDER BY min_score ASC",
            [$setId]
        );
        if (empty($bands)) {
            return ['complete' => false, 'gaps' => ['No active grading bands defined.']];
        }

        $gaps = [];
        $cursor = 0.00;
        foreach ($bands as $b) {
            $min = (float)$b['min_score'];
            $max = (float)$b['max_score'];
            if ($min - $cursor > 0.02) {
                $gaps[] = sprintf('Gap between %.2f and %.2f', $cursor, $min);
            }
            $cursor = max($cursor, $max);
        }
        if (100.00 - $cursor > 0.02) {
            $gaps[] = sprintf('Gap between %.2f and 100.00', $cursor);
        }

        return ['complete' => empty($gaps), 'gaps' => $gaps];
    }
}
