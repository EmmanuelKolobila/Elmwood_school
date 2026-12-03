<?php
/**
 * Assessment & Examination Results Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use PDO;

class Assessment
{
    /**
     * Fetch assessments for a given class, subject, and term
     */
    public static function forClassAndSubject(int $classId, int $subjectId, ?int $academicYearId = null, ?int $termId = null): array
    {
        $sql = "
            SELECT a.*, s.name as subject_name, s.code as subject_code,
                   c.name as class_name, c.nickname as class_nickname,
                   y.name as year_name, t.name as term_name,
                   (SELECT COUNT(*) FROM examination_results er WHERE er.assessment_id = a.id) as graded_students_count
            FROM assessments a
            JOIN subjects s ON s.id = a.subject_id
            JOIN classes c ON c.id = a.class_id
            JOIN academic_years y ON y.id = a.academic_year_id
            JOIN academic_terms t ON t.id = a.term_id
            WHERE a.class_id = ? AND a.subject_id = ?
        ";
        $params = [$classId, $subjectId];

        if ($academicYearId) {
            $sql .= " AND a.academic_year_id = ?";
            $params[] = $academicYearId;
        }

        if ($termId) {
            $sql .= " AND a.term_id = ?";
            $params[] = $termId;
        }

        $sql .= " ORDER BY a.assessment_date DESC, a.id DESC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Find single assessment by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetchOne("
            SELECT a.*, s.name as subject_name, s.code as subject_code,
                   c.name as class_name, c.nickname as class_nickname,
                   y.name as year_name, t.name as term_name
            FROM assessments a
            JOIN subjects s ON s.id = a.subject_id
            JOIN classes c ON c.id = a.class_id
            JOIN academic_years y ON y.id = a.academic_year_id
            JOIN academic_terms t ON t.id = a.term_id
            WHERE a.id = ?
        ", [$id]);
    }

    /**
     * Create assessment entry
     */
    public static function create(array $data): int
    {
        $sql = "
            INSERT INTO assessments (
                class_id, subject_id, academic_year_id, term_id, title,
                assessment_type, max_marks, weight_percentage, assessment_date, created_by, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        Database::query($sql, [
            $data['class_id'],
            $data['subject_id'],
            $data['academic_year_id'],
            $data['term_id'],
            $data['title'],
            $data['assessment_type'] ?? 'Continuous Assessment',
            $data['max_marks'] ?? 100.0,
            $data['weight_percentage'] ?? 100.0,
            $data['assessment_date'],
            $data['created_by'],
        ]);

        return (int)Database::lastInsertId();
    }

    /**
     * Get student marks roster for an assessment
     */
    public static function getMarks(int $assessmentId): array
    {
        $assessment = self::find($assessmentId);
        if (!$assessment) {
            return [];
        }

        $sql = "
            SELECT s.id as student_id, s.student_id as student_code, s.first_name, s.last_name, s.photo,
                   er.id as result_id, er.marks_obtained, er.grade, er.remarks, er.is_approved
            FROM students s
            LEFT JOIN examination_results er ON er.student_id = s.id AND er.assessment_id = ?
            WHERE s.current_class_id = ? AND s.status = 'Active'
            ORDER BY s.first_name ASC, s.last_name ASC
        ";
        return Database::fetchAll($sql, [$assessmentId, $assessment['class_id']]);
    }

    /**
     * Save/update student marks and compute grades
     */
    public static function saveMarks(int $assessmentId, array $studentMarks, int $recordedBy): bool
    {
        $assessment = self::find($assessmentId);
        if (!$assessment) {
            return false;
        }

        $maxMarks = (float)$assessment['max_marks'];
        $db = Database::getConnection();

        $stmt = $db->prepare("
            INSERT INTO examination_results (assessment_id, student_id, marks_obtained, grade, remarks, is_approved, recorded_by, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, 1, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                marks_obtained = VALUES(marks_obtained),
                grade = VALUES(grade),
                remarks = VALUES(remarks),
                recorded_by = VALUES(recorded_by),
                updated_at = NOW()
        ");

        foreach ($studentMarks as $studentId => $data) {
            if ($data['marks_obtained'] === '' || $data['marks_obtained'] === null) {
                continue;
            }

            $score = (float)$data['marks_obtained'];
            $pct = $maxMarks > 0 ? ($score / $maxMarks) * 100.0 : $score;
            $gradeInfo = GradingScale::getGradeForScore($pct);
            $grade = $gradeInfo['grade'];
            $remarks = !empty($data['remarks']) ? trim($data['remarks']) : null;

            $stmt->execute([
                $assessmentId,
                (int)$studentId,
                $score,
                $grade,
                $remarks,
                $recordedBy
            ]);
        }

        return true;
    }

    /**
     * Get recent assessments and scores for a specific student
     */
    public static function getStudentResults(int $studentId, ?int $academicYearId = null, ?int $termId = null): array
    {
        $sql = "
            SELECT er.*, a.title as assessment_title, a.assessment_type, a.max_marks, a.assessment_date,
                   s.name as subject_name, s.code as subject_code,
                   t.name as term_name
            FROM examination_results er
            JOIN assessments a ON a.id = er.assessment_id
            JOIN subjects s ON s.id = a.subject_id
            JOIN academic_terms t ON t.id = a.term_id
            WHERE er.student_id = ?
        ";
        $params = [$studentId];

        if ($academicYearId) {
            $sql .= " AND a.academic_year_id = ?";
            $params[] = $academicYearId;
        }

        if ($termId) {
            $sql .= " AND a.term_id = ?";
            $params[] = $termId;
        }

        $sql .= " ORDER BY a.assessment_date DESC, a.id DESC";

        return Database::fetchAll($sql, $params);
    }
}
