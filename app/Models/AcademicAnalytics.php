<?php
/**
 * Academic Analytics & Performance Reports Model
 * Real database aggregations for Admin Academic Dashboard and Reports
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class AcademicAnalytics
{
    /**
     * Core Academic Dashboard KPIs & Chart Data
     */
    public static function getDashboardData(array $filters = []): array
    {
        $yearId = (int)($filters['academic_year_id'] ?? 1);
        $termId = (int)($filters['term_id'] ?? 1);
        $deptId = !empty($filters['department_id']) ? (int)$filters['department_id'] : null;
        $classId = !empty($filters['class_id']) ? (int)$filters['class_id'] : null;
        $subjectId = !empty($filters['subject_id']) ? (int)$filters['subject_id'] : null;

        $totalActiveSubjects = (int)Database::fetchColumn("SELECT COUNT(*) FROM subjects WHERE is_active = 1 AND is_archived = 0");
        $totalClasses = (int)Database::fetchColumn("SELECT COUNT(*) FROM classes WHERE is_active = 1" . ($deptId ? " AND department_id = {$deptId}" : ""));
        $totalAssignedTeachers = (int)Database::fetchColumn("SELECT COUNT(DISTINCT teacher_id) FROM teacher_subjects WHERE academic_year_id = ? AND is_active = 1", [$yearId]);
        $totalLeadTeachers = (int)Database::fetchColumn("SELECT COUNT(DISTINCT teacher_id) FROM teacher_subjects WHERE academic_year_id = ? AND is_active = 1 AND is_lead_teacher = 1", [$yearId]);
        $totalStudents = (int)Database::fetchColumn("SELECT COUNT(*) FROM students s JOIN classes c ON c.id = s.current_class_id WHERE s.status = 'Active'" . ($deptId ? " AND c.department_id = {$deptId}" : "") . ($classId ? " AND s.current_class_id = {$classId}" : ""));

        // Submission stats
        $subWhere = ["rs.academic_year_id = ?", "rs.term_id = ?"];
        $subParams = [$yearId, $termId];
        if ($deptId) {
            $subWhere[] = "c.department_id = ?";
            $subParams[] = $deptId;
        }
        if ($classId) {
            $subWhere[] = "rs.class_id = ?";
            $subParams[] = $classId;
        }
        if ($subjectId) {
            $subWhere[] = "rs.subject_id = ?";
            $subParams[] = $subjectId;
        }
        $subWhereSql = implode(' AND ', $subWhere);

        $subCounts = Database::fetchAll("
            SELECT rs.workflow_status, COUNT(*) as cnt
            FROM result_submissions rs
            JOIN classes c ON c.id = rs.class_id
            WHERE {$subWhereSql}
            GROUP BY rs.workflow_status
        ", $subParams);

        $statusCounts = [];
        foreach ($subCounts as $sc) {
            $statusCounts[$sc['workflow_status']] = (int)$sc['cnt'];
        }

        $resultsSubmitted = ($statusCounts['SUBMITTED'] ?? 0) + ($statusCounts['LEAD_TEACHER_REVIEW'] ?? 0) + ($statusCounts['ADMIN_REVIEW'] ?? 0) + ($statusCounts['APPROVED'] ?? 0) + ($statusCounts['PUBLISHED'] ?? 0);
        $resultsPendingReview = ($statusCounts['SUBMITTED'] ?? 0) + ($statusCounts['LEAD_TEACHER_REVIEW'] ?? 0) + ($statusCounts['ADMIN_REVIEW'] ?? 0);
        $resultsApproved = ($statusCounts['APPROVED'] ?? 0) + ($statusCounts['PUBLISHED'] ?? 0);

        $expectedSubjectPairs = (int)Database::fetchColumn("
            SELECT COUNT(*)
            FROM class_subjects cs
            JOIN classes c ON c.id = cs.class_id
            WHERE cs.academic_year_id = ? AND cs.is_active = 1
              " . ($deptId ? "AND c.department_id = {$deptId}" : "") . "
              " . ($classId ? "AND cs.class_id = {$classId}" : "") . "
              " . ($subjectId ? "AND cs.subject_id = {$subjectId}" : "") . "
        ", [$yearId]);

        $completionPct = $expectedSubjectPairs > 0 ? round(($resultsSubmitted / $expectedSubjectPairs) * 100, 1) : 0.0;

        // Report card counts
        $rcWhere = ["rc.academic_year_id = ?", "rc.term_id = ?"];
        $rcParams = [$yearId, $termId];
        if ($deptId) {
            $rcWhere[] = "c.department_id = ?";
            $rcParams[] = $deptId;
        }
        if ($classId) {
            $rcWhere[] = "rc.class_id = ?";
            $rcParams[] = $classId;
        }
        $rcWhereSql = implode(' AND ', $rcWhere);

        $rcGenerated = (int)Database::fetchColumn("SELECT COUNT(*) FROM report_cards rc JOIN classes c ON c.id = rc.class_id WHERE {$rcWhereSql}", $rcParams);
        $rcPublished = (int)Database::fetchColumn("SELECT COUNT(*) FROM report_cards rc JOIN classes c ON c.id = rc.class_id WHERE {$rcWhereSql} AND rc.is_published = 1", $rcParams);

        // Class performance comparison chart
        $classPerf = Database::fetchAll("
            SELECT c.id, c.name, c.nickname,
                   ROUND(AVG(ssr.total_weighted_score), 2) as avg_score,
                   COUNT(DISTINCT ssr.student_id) as evaluated_students
            FROM classes c
            LEFT JOIN student_subject_results ssr
                   ON ssr.class_id = c.id AND ssr.academic_year_id = ? AND ssr.term_id = ? AND ssr.is_complete = 1
            WHERE c.is_active = 1 " . ($deptId ? "AND c.department_id = {$deptId}" : "") . "
            GROUP BY c.id
            ORDER BY c.sort_order ASC
        ", [$yearId, $termId]);

        // Subject performance comparison chart
        $subjectPerf = Database::fetchAll("
            SELECT s.id, s.name, s.code,
                   ROUND(AVG(ssr.total_weighted_score), 2) as avg_score,
                   COUNT(ssr.id) as entries_count
            FROM subjects s
            LEFT JOIN student_subject_results ssr
                   ON ssr.subject_id = s.id AND ssr.academic_year_id = ? AND ssr.term_id = ? AND ssr.is_complete = 1
                   " . ($classId ? "AND ssr.class_id = {$classId}" : "") . "
            WHERE s.is_active = 1 AND s.is_archived = 0
            GROUP BY s.id
            HAVING entries_count > 0 OR " . ($subjectId ? "s.id = {$subjectId}" : "1=1") . "
            ORDER BY avg_score DESC, s.name ASC
            LIMIT 12
        ", [$yearId, $termId]);

        // Grade distribution chart
        $gradeDist = Database::fetchAll("
            SELECT COALESCE(ssr.grade, 'N/A') as grade, COUNT(*) as cnt
            FROM student_subject_results ssr
            JOIN classes c ON c.id = ssr.class_id
            WHERE ssr.academic_year_id = ? AND ssr.term_id = ? AND ssr.is_complete = 1
              " . ($deptId ? "AND c.department_id = {$deptId}" : "") . "
              " . ($classId ? "AND ssr.class_id = {$classId}" : "") . "
              " . ($subjectId ? "AND ssr.subject_id = {$subjectId}" : "") . "
            GROUP BY ssr.grade
            ORDER BY FIELD(ssr.grade, 'A*', 'A', 'B', 'C', 'D', 'E', 'F')
        ", [$yearId, $termId]);

        // Term performance trends across terms in selected year
        $termTrends = Database::fetchAll("
            SELECT t.name as term_name, t.term_number,
                   ROUND(AVG(ssr.total_weighted_score), 2) as avg_score,
                   COUNT(ssr.id) as entries_count
            FROM academic_terms t
            LEFT JOIN student_subject_results ssr
                   ON ssr.term_id = t.id AND ssr.academic_year_id = ? AND ssr.is_complete = 1
            WHERE t.academic_year_id = ?
            GROUP BY t.id
            ORDER BY t.term_number ASC
        ", [$yearId, $yearId]);

        // Classes & Subjects with outstanding (unsubmitted/unapproved) results
        $outstandingItems = Database::fetchAll("
            SELECT cs.class_id, cs.subject_id,
                   c.name as class_name, c.nickname as class_nickname,
                   s.name as subject_name, s.code as subject_code,
                   lu.first_name as lead_first, lu.last_name as lead_last,
                   COALESCE(rs.workflow_status, 'NOT_STARTED') as workflow_status
            FROM class_subjects cs
            JOIN classes c ON c.id = cs.class_id
            JOIN subjects s ON s.id = cs.subject_id
            LEFT JOIN teachers lt ON lt.id = cs.lead_teacher_id
            LEFT JOIN users lu ON lu.id = lt.user_id
            LEFT JOIN result_submissions rs
                   ON rs.class_id = cs.class_id AND rs.subject_id = cs.subject_id
                  AND rs.academic_year_id = ? AND rs.term_id = ?
            WHERE cs.academic_year_id = ? AND cs.is_active = 1
              AND (rs.workflow_status IS NULL OR rs.workflow_status NOT IN ('APPROVED', 'PUBLISHED'))
              " . ($deptId ? "AND c.department_id = {$deptId}" : "") . "
              " . ($classId ? "AND cs.class_id = {$classId}" : "") . "
            ORDER BY c.sort_order ASC, s.name ASC
            LIMIT 20
        ", [$yearId, $termId, $yearId]);

        return [
            'kpis' => [
                'active_subjects'      => $totalActiveSubjects,
                'total_classes'        => $totalClasses,
                'assigned_teachers'    => $totalAssignedTeachers,
                'lead_teachers'        => $totalLeadTeachers,
                'total_students'       => $totalStudents,
                'results_submitted'    => $resultsSubmitted,
                'results_pending'      => $resultsPendingReview,
                'results_approved'     => $resultsApproved,
                'report_cards_gen'     => $rcGenerated,
                'report_cards_pub'     => $rcPublished,
                'expected_pairs'       => $expectedSubjectPairs,
                'completion_pct'       => $completionPct,
            ],
            'class_performance'   => $classPerf,
            'subject_performance' => $subjectPerf,
            'grade_distribution'  => $gradeDist,
            'term_trends'         => $termTrends,
            'outstanding_items'   => $outstandingItems,
            'status_counts'       => $statusCounts,
        ];
    }

    /**
     * Generate specific report dataset by report_type
     */
    public static function getReport(string $reportType, array $filters = []): array
    {
        $yearId = (int)($filters['academic_year_id'] ?? 1);
        $termId = (int)($filters['term_id'] ?? 1);
        $classId = !empty($filters['class_id']) ? (int)$filters['class_id'] : null;
        $subjectId = !empty($filters['subject_id']) ? (int)$filters['subject_id'] : null;
        $studentId = !empty($filters['student_id']) ? (int)$filters['student_id'] : null;

        switch ($reportType) {
            case 'class_performance':
                return Database::fetchAll("
                    SELECT c.name as class_name, c.nickname, d.name as department_name,
                           COUNT(DISTINCT st.id) as active_students,
                           COUNT(DISTINCT ssr.student_id) as graded_students,
                           ROUND(AVG(ssr.total_weighted_score), 2) as average_score,
                           MAX(ssr.total_weighted_score) as highest_score,
                           MIN(ssr.total_weighted_score) as lowest_score
                    FROM classes c
                    JOIN departments d ON d.id = c.department_id
                    LEFT JOIN students st ON st.current_class_id = c.id AND st.status = 'Active'
                    LEFT JOIN student_subject_results ssr ON ssr.class_id = c.id AND ssr.academic_year_id = ? AND ssr.term_id = ? AND ssr.is_complete = 1
                    WHERE c.is_active = 1 " . ($classId ? "AND c.id = {$classId}" : "") . "
                    GROUP BY c.id
                    ORDER BY c.sort_order ASC
                ", [$yearId, $termId]);

            case 'subject_performance':
                return Database::fetchAll("
                    SELECT s.code as subject_code, s.name as subject_name, s.category,
                           COUNT(ssr.id) as entries,
                           ROUND(AVG(ssr.total_weighted_score), 2) as average_score,
                           MAX(ssr.total_weighted_score) as highest_score,
                           MIN(ssr.total_weighted_score) as lowest_score,
                           SUM(CASE WHEN ssr.total_weighted_score >= 50 THEN 1 ELSE 0 END) as pass_count
                    FROM subjects s
                    LEFT JOIN student_subject_results ssr ON ssr.subject_id = s.id AND ssr.academic_year_id = ? AND ssr.term_id = ? AND ssr.is_complete = 1
                        " . ($classId ? "AND ssr.class_id = {$classId}" : "") . "
                    WHERE s.is_active = 1 AND s.is_archived = 0 " . ($subjectId ? "AND s.id = {$subjectId}" : "") . "
                    GROUP BY s.id
                    ORDER BY average_score DESC, s.name ASC
                ", [$yearId, $termId]);

            case 'teacher_submission':
                return Database::fetchAll("
                    SELECT t.staff_id, CONCAT(u.first_name, ' ', u.last_name) as teacher_name,
                           c.name as class_name, s.name as subject_name,
                           ts.is_lead_teacher,
                           COALESCE(rs.workflow_status, 'NOT_STARTED') as workflow_status,
                           rs.submitted_at, rs.approved_at
                    FROM teacher_subjects ts
                    JOIN teachers t ON t.id = ts.teacher_id
                    JOIN users u ON u.id = t.user_id
                    JOIN classes c ON c.id = ts.class_id
                    JOIN subjects s ON s.id = ts.subject_id
                    LEFT JOIN result_submissions rs ON rs.class_id = ts.class_id AND rs.subject_id = ts.subject_id AND rs.academic_year_id = ? AND rs.term_id = ?
                    WHERE ts.academic_year_id = ? AND ts.is_active = 1
                      " . ($classId ? "AND ts.class_id = {$classId}" : "") . "
                    ORDER BY c.sort_order ASC, s.name ASC, u.first_name ASC
                ", [$yearId, $termId, $yearId]);

            case 'incomplete_results':
                return Database::fetchAll("
                    SELECT st.student_id as student_code, CONCAT(st.first_name, ' ', st.last_name) as student_name,
                           c.name as class_name, sub.name as subject_name,
                           COALESCE(ssr.workflow_status, 'MISSING') as status
                    FROM students st
                    JOIN classes c ON c.id = st.current_class_id
                    JOIN class_subjects cs ON cs.class_id = c.id AND cs.academic_year_id = ? AND cs.is_active = 1 AND cs.is_compulsory = 1
                    JOIN subjects sub ON sub.id = cs.subject_id
                    LEFT JOIN student_subject_results ssr ON ssr.student_id = st.id AND ssr.subject_id = cs.subject_id AND ssr.academic_year_id = ? AND ssr.term_id = ?
                    WHERE st.status = 'Active'
                      AND (ssr.id IS NULL OR ssr.is_complete = 0)
                      " . ($classId ? "AND st.current_class_id = {$classId}" : "") . "
                    ORDER BY c.sort_order ASC, st.first_name ASC, sub.name ASC
                    LIMIT 200
                ", [$yearId, $yearId, $termId]);

            case 'academic_support':
                return Database::fetchAll("
                    SELECT st.student_id as student_code, CONCAT(st.first_name, ' ', st.last_name) as student_name,
                           c.name as class_name, sub.name as subject_name,
                           ssr.total_weighted_score, ssr.grade, ssr.remark
                    FROM student_subject_results ssr
                    JOIN students st ON st.id = ssr.student_id
                    JOIN classes c ON c.id = ssr.class_id
                    JOIN subjects sub ON sub.id = ssr.subject_id
                    WHERE ssr.academic_year_id = ? AND ssr.term_id = ?
                      AND ssr.total_weighted_score < 50.00 AND ssr.is_complete = 1
                      " . ($classId ? "AND ssr.class_id = {$classId}" : "") . "
                    ORDER BY ssr.total_weighted_score ASC
                ", [$yearId, $termId]);

            case 'class_ranking':
                $settings = ReportCardSetting::get();
                if (empty($settings['show_class_position'])) {
                    return [];
                }
                return Database::fetchAll("
                    SELECT rc.class_position, st.student_id as student_code, CONCAT(st.first_name, ' ', st.last_name) as student_name,
                           c.name as class_name, rc.subjects_count, rc.total_score, rc.average_score, rc.overall_grade
                    FROM report_cards rc
                    JOIN students st ON st.id = rc.student_id
                    JOIN classes c ON c.id = rc.class_id
                    WHERE rc.academic_year_id = ? AND rc.term_id = ? AND rc.class_position IS NOT NULL
                      " . ($classId ? "AND rc.class_id = {$classId}" : "") . "
                    ORDER BY c.sort_order ASC, rc.class_position ASC
                ", [$yearId, $termId]);

            case 'term_comparison':
                return Database::fetchAll("
                    SELECT t.name as term_name, c.name as class_name,
                           COUNT(ssr.id) as entries,
                           ROUND(AVG(ssr.total_weighted_score), 2) as average_score
                    FROM academic_terms t
                    CROSS JOIN classes c
                    LEFT JOIN student_subject_results ssr ON ssr.term_id = t.id AND ssr.class_id = c.id AND ssr.academic_year_id = ? AND ssr.is_complete = 1
                    WHERE t.academic_year_id = ? AND c.is_active = 1
                      " . ($classId ? "AND c.id = {$classId}" : "") . "
                    GROUP BY t.id, c.id
                    ORDER BY c.sort_order ASC, t.term_number ASC
                ", [$yearId, $yearId]);

            case 'individual_student':
                if (!$studentId) {
                    return [];
                }
                return Database::fetchAll("
                    SELECT sub.code as subject_code, sub.name as subject_name,
                           ssr.total_weighted_score, ssr.grade, ssr.remark, ssr.workflow_status
                    FROM student_subject_results ssr
                    JOIN subjects sub ON sub.id = ssr.subject_id
                    WHERE ssr.student_id = ? AND ssr.academic_year_id = ? AND ssr.term_id = ?
                    ORDER BY sub.name ASC
                ", [$studentId, $yearId, $termId]);

            default:
                return [];
        }
    }
}
