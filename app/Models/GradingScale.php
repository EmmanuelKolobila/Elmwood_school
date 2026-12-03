<?php
/**
 * Grading Scale Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class GradingScale
{
    public static function all(): array
    {
        return Database::fetchAll("SELECT * FROM grading_scales WHERE is_active = 1 ORDER BY min_score DESC");
    }

    /**
     * Compute grade, grade point and description for score percentage
     */
    public static function getGradeForScore(float $score): array
    {
        $scales = self::all();
        foreach ($scales as $s) {
            if ($score >= (float)$s['min_score'] && $score <= (float)$s['max_score']) {
                return $s;
            }
        }

        // Fallback for > 100 or edge cases
        if ($score >= 90) {
            return ['grade' => 'A*', 'grade_point' => 4.0, 'description' => 'Outstanding Mastery'];
        }
        return ['grade' => 'F', 'grade_point' => 0.0, 'description' => 'Requires Intensive Intervention'];
    }
}
