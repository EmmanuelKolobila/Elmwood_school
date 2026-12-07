<?php
/**
 * Student Academic Comments & Development Observations Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class AcademicComment
{
    public const PREPARED_COMMENTS = [
        'academic_performance_comment' => [
            'Demonstrates strong understanding across core subjects and consistently produces work of high quality.',
            'Shows steady progress this term and approaches classroom tasks with growing confidence.',
            'Capable learner who benefits from consistent practice and structured revision at home.',
            'Requires focused support and extra reinforcement in foundational concepts.',
        ],
        'strengths' => [
            'Strong analytical thinking, active class participation, and neat presentation of work.',
            'Excellent reading comprehension, curiosity during practical lessons, and teamwork.',
            'Polite, well-organized, and eager to assist classmates during group projects.',
        ],
        'areas_requiring_improvement' => [
            'Continue building speed and accuracy in timed written assessments.',
            'Needs to double-check workings carefully and complete homework assignments consistently.',
            'Focus on organizing thoughts clearly before oral presentations and written essays.',
        ],
        'recommendations' => [
            'Encourage 20 minutes of daily independent reading and regular revision of core concepts.',
            'Maintain current positive momentum and take on additional challenge projects next term.',
            'Schedule periodic check-ins with subject teachers to reinforce difficult topics early.',
        ],
    ];

    public const CONDUCT_OPTIONS = ['Exemplary', 'Very Good', 'Good', 'Satisfactory', 'Needs Improvement'];
    public const ATTITUDE_OPTIONS = ['Enthusiastic & Proactive', 'Diligent & Focused', 'Cooperative', 'Quiet & Steady', 'Requires Encouragement'];
    public const PROMOTION_OPTIONS = ['Promoted to Next Class', 'On Track (Term Progression)', 'Promoted on Probation', 'Recommended for Academic Support', 'Pending Final Term Review'];

    /**
     * Get saved development comments for a student in a term
     */
    public static function getForStudent(int $studentId, int $yearId, int $termId): ?array
    {
        return Database::fetchOne("
            SELECT * FROM student_academic_comments
            WHERE student_id = ? AND academic_year_id = ? AND term_id = ?
            LIMIT 1
        ", [$studentId, $yearId, $termId]);
    }

    /**
     * Save or update student development comments & sync to draft report_cards if present
     */
    public static function save(int $studentId, int $classId, int $yearId, int $termId, array $data, int $userId): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO student_academic_comments
            (student_id, class_id, academic_year_id, term_id,
             academic_performance_comment, strengths, areas_requiring_improvement,
             behaviour_conduct, attitude, participation, attendance_observations,
             recommendations, promotion_status, headteacher_comment, updated_by_user_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                class_id = VALUES(class_id),
                academic_performance_comment = VALUES(academic_performance_comment),
                strengths = VALUES(strengths),
                areas_requiring_improvement = VALUES(areas_requiring_improvement),
                behaviour_conduct = VALUES(behaviour_conduct),
                attitude = VALUES(attitude),
                participation = VALUES(participation),
                attendance_observations = VALUES(attendance_observations),
                recommendations = VALUES(recommendations),
                promotion_status = VALUES(promotion_status),
                headteacher_comment = COALESCE(VALUES(headteacher_comment), headteacher_comment),
                updated_by_user_id = VALUES(updated_by_user_id),
                updated_at = NOW()
        ");

        $stmt->execute([
            $studentId,
            $classId,
            $yearId,
            $termId,
            !empty($data['academic_performance_comment']) ? trim((string)$data['academic_performance_comment']) : null,
            !empty($data['strengths']) ? trim((string)$data['strengths']) : null,
            !empty($data['areas_requiring_improvement']) ? trim((string)$data['areas_requiring_improvement']) : null,
            !empty($data['behaviour_conduct']) ? trim((string)$data['behaviour_conduct']) : null,
            !empty($data['attitude']) ? trim((string)$data['attitude']) : null,
            !empty($data['participation']) ? trim((string)$data['participation']) : null,
            !empty($data['attendance_observations']) ? trim((string)$data['attendance_observations']) : null,
            !empty($data['recommendations']) ? trim((string)$data['recommendations']) : null,
            !empty($data['promotion_status']) ? trim((string)$data['promotion_status']) : null,
            !empty($data['headteacher_comment']) ? trim((string)$data['headteacher_comment']) : null,
            $userId,
        ]);

        // Also mirror into unlocked report_card row if one exists
        Database::query("
            UPDATE report_cards
            SET teacher_comments = ?,
                head_teacher_comments = COALESCE(?, head_teacher_comments),
                conduct = ?,
                attitude = ?,
                strengths = ?,
                areas_requiring_improvement = ?,
                participation = ?,
                attendance_observations = ?,
                recommendations = ?,
                promotion_status = ?,
                updated_at = NOW()
            WHERE student_id = ? AND academic_year_id = ? AND term_id = ? AND is_locked = 0
        ", [
            !empty($data['academic_performance_comment']) ? trim((string)$data['academic_performance_comment']) : null,
            !empty($data['headteacher_comment']) ? trim((string)$data['headteacher_comment']) : null,
            !empty($data['behaviour_conduct']) ? trim((string)$data['behaviour_conduct']) : null,
            !empty($data['attitude']) ? trim((string)$data['attitude']) : null,
            !empty($data['strengths']) ? trim((string)$data['strengths']) : null,
            !empty($data['areas_requiring_improvement']) ? trim((string)$data['areas_requiring_improvement']) : null,
            !empty($data['participation']) ? trim((string)$data['participation']) : null,
            !empty($data['attendance_observations']) ? trim((string)$data['attendance_observations']) : null,
            !empty($data['recommendations']) ? trim((string)$data['recommendations']) : null,
            !empty($data['promotion_status']) ? trim((string)$data['promotion_status']) : null,
            $studentId, $yearId, $termId
        ]);

        AcademicAuditLog::record('academic_comment_saved', 'student_academic_comment', "{$studentId}-{$yearId}-{$termId}", [
            'student_id'       => $studentId,
            'class_id'         => $classId,
            'academic_year_id' => $yearId,
            'term_id'          => $termId,
            'new_value'        => ['conduct' => $data['behaviour_conduct'] ?? null, 'promotion_status' => $data['promotion_status'] ?? null],
        ]);

        return true;
    }
}
