<?php
/**
 * Report Card Generation, Snapshot & Publishing Model
 * Uses dynamic assessment structures, real attendance logs, grading snapshots, and optional ranking
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class ReportCard
{
    /**
     * Find single report card with subject breakdown, component scores, snapshots, and comments
     */
    public static function find(int $id): ?array
    {
        $rc = Database::fetchOne("
            SELECT rc.*,
                   s.student_id as student_code, s.first_name, s.middle_name, s.last_name, s.photo, s.gender, s.date_of_birth,
                   c.name as class_name, c.nickname as class_nickname, c.room_number,
                   d.name as department_name,
                   y.name as year_name,
                   t.name as term_name, t.term_number,
                   u.first_name as approved_by_first, u.last_name as approved_by_last,
                   pu.first_name as published_by_first, pu.last_name as published_by_last
            FROM report_cards rc
            JOIN students s ON s.id = rc.student_id
            JOIN classes c ON c.id = rc.class_id
            JOIN departments d ON d.id = c.department_id
            JOIN academic_years y ON y.id = rc.academic_year_id
            JOIN academic_terms t ON t.id = rc.term_id
            LEFT JOIN users u ON u.id = rc.approved_by
            LEFT JOIN users pu ON pu.id = rc.published_by
            WHERE rc.id = ?
        ", [$id]);

        if ($rc) {
            $rc['subjects'] = self::getSubjects($id);
            $rc['class_teacher_name'] = self::getClassTeacherName((int)$rc['class_id'], (int)$rc['academic_year_id']);
            $rc['template'] = !empty($rc['template_snapshot'])
                ? (json_decode($rc['template_snapshot'], true) ?: ReportCardSetting::get())
                : ReportCardSetting::get();
            $rc['grading_snapshot_list'] = !empty($rc['grading_scale_snapshot'])
                ? (json_decode($rc['grading_scale_snapshot'], true) ?: GradingScale::all())
                : GradingScale::all();
        }

        return $rc;
    }

    public static function getClassTeacherName(int $classId, int $yearId): string
    {
        $row = Database::fetchOne("
            SELECT u.first_name, u.last_name
            FROM teachers t
            JOIN users u ON u.id = t.user_id
            LEFT JOIN teacher_subjects ts ON ts.teacher_id = t.id AND ts.class_id = ? AND ts.academic_year_id = ? AND ts.is_lead_teacher = 1
            WHERE t.assigned_class_id = ? OR ts.id IS NOT NULL
            ORDER BY ts.is_lead_teacher DESC, t.id ASC
            LIMIT 1
        ", [$classId, $yearId, $classId]);

        return $row ? trim($row['first_name'] . ' ' . $row['last_name']) : 'Class / Lead Teacher';
    }

    /**
     * Find report card for specific student, year, and term
     */
    public static function findByStudentAndTerm(int $studentId, int $academicYearId, int $termId): ?array
    {
        $id = Database::fetchColumn("
            SELECT id FROM report_cards
            WHERE student_id = ? AND academic_year_id = ? AND term_id = ?
        ", [$studentId, $academicYearId, $termId]);

        return $id ? self::find((int)$id) : null;
    }

    /**
     * Get subject scores on a report card (including dynamic component breakdowns)
     */
    public static function getSubjects(int $reportCardId): array
    {
        $rows = Database::fetchAll("
            SELECT rcs.*, s.name as subject_name, s.code as subject_code, s.category as subject_category
            FROM report_card_subjects rcs
            JOIN subjects s ON s.id = rcs.subject_id
            WHERE rcs.report_card_id = ?
            ORDER BY rcs.is_compulsory DESC, s.name ASC
        ", [$reportCardId]);

        foreach ($rows as &$r) {
            $r['components'] = !empty($r['component_scores_json'])
                ? (json_decode($r['component_scores_json'], true) ?: [])
                : [];
        }

        return $rows;
    }

    /**
     * Check readiness of a student's results for report card generation
     */
    public static function checkStudentReadiness(int $studentId, int $classId, int $yearId, int $termId): array
    {
        $assignedSubjects = ClassSubject::getForClass($classId, $yearId);
        if (empty($assignedSubjects)) {
            return ['ready' => false, 'reason' => 'No active subjects assigned to this class.', 'missing_subjects' => [], 'unapproved_subjects' => [], 'results' => []];
        }

        $results = Database::fetchAll("
            SELECT ssr.*, s.name as subject_name, s.code as subject_code
            FROM student_subject_results ssr
            JOIN subjects s ON s.id = ssr.subject_id
            WHERE ssr.student_id = ? AND ssr.academic_year_id = ? AND ssr.term_id = ?
        ", [$studentId, $yearId, $termId]);

        $resBySubj = [];
        foreach ($results as $r) {
            $resBySubj[(int)$r['subject_id']] = $r;
        }

        $missing = [];
        $unapproved = [];
        foreach ($assignedSubjects as $as) {
            $sid = (int)$as['subject_id'];
            $res = $resBySubj[$sid] ?? null;
            if (!$res || (int)$res['is_complete'] === 0) {
                if ((int)$as['is_compulsory'] === 1) {
                    $missing[] = $as['subject_name'];
                }
            } elseif (!in_array($res['workflow_status'], ['APPROVED', 'PUBLISHED'], true)) {
                $unapproved[] = $as['subject_name'] . ' (' . $res['workflow_status'] . ')';
            }
        }

        $ready = empty($missing) && empty($unapproved);
        $reason = '';
        if (!empty($missing)) {
            $reason = 'Missing marks in: ' . implode(', ', $missing);
        } elseif (!empty($unapproved)) {
            $reason = 'Unapproved results in: ' . implode(', ', $unapproved);
        }

        return [
            'ready'               => $ready,
            'reason'              => $reason,
            'missing_subjects'    => $missing,
            'unapproved_subjects' => $unapproved,
            'results'             => $results,
            'assigned_subjects'   => $assignedSubjects,
        ];
    }

    /**
     * Generate official report card strictly from approved student_subject_results & real attendance
     * Returns ['success' => bool, 'id' => int|null, 'message' => string]
     */
    public static function generateOfficial(
        int $studentId,
        int $classId,
        int $yearId,
        int $termId,
        bool $requireApproved = true
    ): array {
        $existing = Database::fetchOne("
            SELECT * FROM report_cards
            WHERE student_id = ? AND academic_year_id = ? AND term_id = ?
        ", [$studentId, $yearId, $termId]);

        if ($existing && (int)$existing['is_locked'] === 1) {
            return ['success' => false, 'id' => (int)$existing['id'], 'message' => 'This report card is locked and cannot be overwritten.'];
        }

        $readiness = self::checkStudentReadiness($studentId, $classId, $yearId, $termId);
        if ($requireApproved && !$readiness['ready']) {
            return ['success' => false, 'id' => null, 'message' => $readiness['reason']];
        }

        $results = $readiness['results'];
        if (empty($results)) {
            return ['success' => false, 'id' => null, 'message' => 'No subject results entered for this student yet.'];
        }

        // Actual attendance for the term dates
        $term = Database::fetchOne("SELECT start_date, end_date FROM academic_terms WHERE id = ?", [$termId]);
        $attWhere = "student_id = ?";
        $attParams = [$studentId];
        if ($term && !empty($term['start_date']) && !empty($term['end_date'])) {
            $attWhere .= " AND date BETWEEN ? AND ?";
            $attParams[] = $term['start_date'];
            $attParams[] = $term['end_date'];
        }
        $attRow = Database::fetchOne("
            SELECT COUNT(*) as total_days,
                   SUM(CASE WHEN status IN ('Present','Late','Excused') THEN 1 ELSE 0 END) as present_days
            FROM attendance WHERE {$attWhere}
        ", $attParams);

        $totalDays = (int)($attRow['total_days'] ?? 0);
        $presentDays = (int)($attRow['present_days'] ?? 0);

        $settings = ReportCardSetting::get();
        $scaleSet = GradingScale::resolveSetForClass($classId);
        $gradingBands = $scaleSet['bands'] ?? GradingScale::all();
        $comments = AcademicComment::getForStudent($studentId, $yearId, $termId);

        // Compute aggregate scores
        $totalScore = 0.00;
        $subjectCount = 0;
        foreach ($results as $r) {
            if ((int)$r['is_complete'] === 1 || (float)$r['total_weighted_score'] > 0) {
                $totalScore += (float)$r['total_weighted_score'];
                $subjectCount++;
            }
        }
        $totalScore = round($totalScore, 2);
        $averageScore = $subjectCount > 0 ? round($totalScore / $subjectCount, 2) : 0.00;
        $overallGradeInfo = GradingScale::getGradeForScore($averageScore, (int)($scaleSet['id'] ?? 1), $gradingBands);

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $templateSnap = json_encode($settings);
            $gradingSnap = json_encode($gradingBands);

            if ($existing) {
                $rcId = (int)$existing['id'];
                $db->prepare("
                    UPDATE report_cards
                    SET class_id = ?, attendance_total = ?, attendance_present = ?,
                        total_score = ?, average_score = ?, subjects_count = ?,
                        overall_grade = ?, overall_remark = ?,
                        teacher_comments = COALESCE(?, teacher_comments),
                        head_teacher_comments = COALESCE(?, head_teacher_comments),
                        conduct = COALESCE(?, conduct),
                        attitude = COALESCE(?, attitude),
                        strengths = COALESCE(?, strengths),
                        areas_requiring_improvement = COALESCE(?, areas_requiring_improvement),
                        participation = COALESCE(?, participation),
                        attendance_observations = COALESCE(?, attendance_observations),
                        recommendations = COALESCE(?, recommendations),
                        promotion_status = COALESCE(?, promotion_status),
                        template_snapshot = ?, grading_scale_snapshot = ?,
                        updated_at = NOW()
                    WHERE id = ?
                ")->execute([
                    $classId, $totalDays, $presentDays,
                    $totalScore, $averageScore, $subjectCount,
                    $overallGradeInfo['grade'], $overallGradeInfo['description'],
                    $comments['academic_performance_comment'] ?? null,
                    $comments['headteacher_comment'] ?? null,
                    $comments['behaviour_conduct'] ?? null,
                    $comments['attitude'] ?? null,
                    $comments['strengths'] ?? null,
                    $comments['areas_requiring_improvement'] ?? null,
                    $comments['participation'] ?? null,
                    $comments['attendance_observations'] ?? null,
                    $comments['recommendations'] ?? null,
                    $comments['promotion_status'] ?? null,
                    $templateSnap, $gradingSnap,
                    $rcId
                ]);
            } else {
                $db->prepare("
                    INSERT INTO report_cards
                    (student_id, class_id, academic_year_id, term_id,
                     attendance_total, attendance_present, total_score, average_score, subjects_count,
                     overall_grade, overall_remark, teacher_comments, head_teacher_comments,
                     conduct, attitude, strengths, areas_requiring_improvement, participation,
                     attendance_observations, recommendations, promotion_status,
                     status, is_approved, is_published, is_locked, template_snapshot, grading_scale_snapshot,
                     created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'DRAFT', 0, 0, 0, ?, ?, NOW(), NOW())
                ")->execute([
                    $studentId, $classId, $yearId, $termId,
                    $totalDays, $presentDays, $totalScore, $averageScore, $subjectCount,
                    $overallGradeInfo['grade'], $overallGradeInfo['description'],
                    $comments['academic_performance_comment'] ?? null,
                    $comments['headteacher_comment'] ?? null,
                    $comments['behaviour_conduct'] ?? null,
                    $comments['attitude'] ?? null,
                    $comments['strengths'] ?? null,
                    $comments['areas_requiring_improvement'] ?? null,
                    $comments['participation'] ?? null,
                    $comments['attendance_observations'] ?? null,
                    $comments['recommendations'] ?? null,
                    $comments['promotion_status'] ?? null,
                    $templateSnap, $gradingSnap,
                ]);
                $rcId = (int)$db->lastInsertId();
            }

            // Upsert report_card_subjects dynamically from student_assessment_scores
            $subStmt = $db->prepare("
                INSERT INTO report_card_subjects
                (report_card_id, subject_id, assessment_marks, exam_marks, total_marks, grade, teacher_remarks, component_scores_json)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    assessment_marks = VALUES(assessment_marks),
                    exam_marks = VALUES(exam_marks),
                    total_marks = VALUES(total_marks),
                    grade = VALUES(grade),
                    teacher_remarks = VALUES(teacher_remarks),
                    component_scores_json = VALUES(component_scores_json)
            ");

            foreach ($results as $r) {
                $compRows = Database::fetchAll("
                    SELECT component_id, component_name, raw_score, max_raw_mark, weight_percentage, weighted_score
                    FROM student_assessment_scores
                    WHERE subject_result_id = ?
                    ORDER BY id ASC
                ", [(int)$r['id']]);

                $courseworkSum = 0.00;
                $examSum = 0.00;
                foreach ($compRows as $cr) {
                    if (stripos($cr['component_name'], 'exam') !== false) {
                        $examSum += (float)$cr['weighted_score'];
                    } else {
                        $courseworkSum += (float)$cr['weighted_score'];
                    }
                }

                $subStmt->execute([
                    $rcId,
                    (int)$r['subject_id'],
                    round($courseworkSum, 2),
                    round($examSum, 2),
                    round((float)$r['total_weighted_score'], 2),
                    $r['grade'] ?? 'F',
                    $r['teacher_remark'] ?: ($r['remark'] ?? ''),
                    json_encode($compRows),
                ]);
            }

            $db->commit();

            // Recalculate class ranking if enabled
            if (!empty($settings['show_class_position'])) {
                self::recalculateClassPositions($classId, $yearId, $termId, !empty($settings['rank_incomplete_students']));
            } else {
                Database::query("UPDATE report_cards SET class_position = NULL WHERE class_id = ? AND academic_year_id = ? AND term_id = ?", [$classId, $yearId, $termId]);
            }

            AcademicAuditLog::record('report_card_generated', 'report_card', (string)$rcId, [
                'student_id'       => $studentId,
                'class_id'         => $classId,
                'academic_year_id' => $yearId,
                'term_id'          => $termId,
                'new_value'        => ['total_score' => $totalScore, 'average' => $averageScore, 'grade' => $overallGradeInfo['grade']],
            ]);

            return ['success' => true, 'id' => $rcId, 'message' => 'Report card generated accurately from approved results.'];
        } catch (\Throwable $e) {
            $db->rollBack();
            return ['success' => false, 'id' => null, 'message' => 'Error generating report card: ' . $e->getMessage()];
        }
    }

    /**
     * Consistent competition ranking (ties share same rank, next rank skips accordingly: 1, 1, 3)
     */
    public static function recalculateClassPositions(int $classId, int $yearId, int $termId, bool $rankIncomplete = false): void
    {
        $cards = Database::fetchAll("
            SELECT id, student_id, average_score, subjects_count
            FROM report_cards
            WHERE class_id = ? AND academic_year_id = ? AND term_id = ?
            ORDER BY average_score DESC, total_score DESC
        ", [$classId, $yearId, $termId]);

        $totalInClass = (int)Database::fetchColumn("SELECT COUNT(*) FROM students WHERE current_class_id = ? AND status = 'Active'", [$classId]);

        $eligible = [];
        foreach ($cards as $c) {
            if (!$rankIncomplete) {
                $readiness = self::checkStudentReadiness((int)$c['student_id'], $classId, $yearId, $termId);
                if (!empty($readiness['missing_subjects'])) {
                    Database::query("UPDATE report_cards SET class_position = NULL, class_total_students = ? WHERE id = ?", [$totalInClass, $c['id']]);
                    continue;
                }
            }
            $eligible[] = $c;
        }

        $rank = 0;
        $prevScore = null;
        $idx = 0;
        foreach ($eligible as $c) {
            $idx++;
            $score = (float)$c['average_score'];
            if ($prevScore === null || abs($score - $prevScore) > 0.001) {
                $rank = $idx;
                $prevScore = $score;
            }
            Database::query("UPDATE report_cards SET class_position = ?, class_total_students = ? WHERE id = ?", [$rank, $totalInClass, $c['id']]);
        }
    }

    /**
     * Backward-compatible wrapper used by existing teacher controller
     */
    public static function generateOrGet(int $studentId, int $classId, int $academicYearId, int $termId): int
    {
        $res = self::generateOfficial($studentId, $classId, $academicYearId, $termId, false);
        if (!empty($res['id'])) {
            return (int)$res['id'];
        }
        $existing = self::findByStudentAndTerm($studentId, $academicYearId, $termId);
        return $existing ? (int)$existing['id'] : 0;
    }

    /**
     * Fetch all students in class with their report card & readiness status
     */
    public static function forClass(int $classId, int $academicYearId, int $termId): array
    {
        $students = Database::fetchAll("
            SELECT s.id as student_id, s.student_id as student_code, s.first_name, s.last_name, s.photo,
                   rc.id as report_card_id, rc.attendance_total, rc.attendance_present,
                   rc.total_score, rc.average_score, rc.overall_grade, rc.class_position,
                   rc.teacher_comments, rc.head_teacher_comments, rc.is_approved, rc.is_published,
                   rc.is_locked, rc.status as report_status, rc.approved_at, rc.published_at,
                   u.first_name as approved_by_first, u.last_name as approved_by_last
            FROM students s
            LEFT JOIN report_cards rc ON rc.student_id = s.id AND rc.academic_year_id = ? AND rc.term_id = ?
            LEFT JOIN users u ON u.id = rc.approved_by
            WHERE s.current_class_id = ? AND s.status = 'Active'
            ORDER BY s.first_name ASC, s.last_name ASC
        ", [$academicYearId, $termId, $classId]);

        foreach ($students as &$st) {
            $st['readiness'] = self::checkStudentReadiness((int)$st['student_id'], $classId, $academicYearId, $termId);
        }

        return $students;
    }

    /**
     * Save teacher and headteacher comments on report card
     */
    public static function saveComments(int $reportCardId, ?string $teacherComments, ?string $headTeacherComments = null): bool
    {
        $rc = self::find($reportCardId);
        if ($rc && (int)$rc['is_locked'] === 1) {
            return false;
        }
        return Database::query("
            UPDATE report_cards
            SET teacher_comments = ?, head_teacher_comments = ?, updated_at = NOW()
            WHERE id = ?
        ", [$teacherComments, $headTeacherComments, $reportCardId]) > 0;
    }

    /**
     * Approve report card (locks historical grading/template snapshot)
     */
    public static function approve(int $reportCardId, int $approvedBy): bool
    {
        $rc = self::find($reportCardId);
        if (!$rc) {
            return false;
        }
        $settings = ReportCardSetting::get();
        $scaleSet = GradingScale::resolveSetForClass((int)$rc['class_id']);
        $templateSnap = $rc['template_snapshot'] ?: json_encode($settings);
        $gradingSnap = $rc['grading_scale_snapshot'] ?: json_encode($scaleSet['bands'] ?? GradingScale::all());

        Database::query("
            UPDATE report_cards
            SET is_approved = 1, status = CASE WHEN is_published = 1 THEN 'PUBLISHED' ELSE 'APPROVED' END,
                approved_by = ?, approved_at = NOW(),
                template_snapshot = ?, grading_scale_snapshot = ?, updated_at = NOW()
            WHERE id = ?
        ", [$approvedBy, $templateSnap, $gradingSnap, $reportCardId]);

        AcademicAuditLog::record('report_card_approved', 'report_card', (string)$reportCardId, [
            'student_id'       => (int)$rc['student_id'],
            'class_id'         => (int)$rc['class_id'],
            'academic_year_id' => (int)$rc['academic_year_id'],
            'term_id'          => (int)$rc['term_id'],
        ]);

        return true;
    }

    /**
     * Publish report card to Parent Portal (only if approved!) & notify parents once
     */
    public static function publish(int $reportCardId, ?int $publishedBy = null): bool
    {
        $rc = self::find($reportCardId);
        if (!$rc || (int)$rc['is_approved'] !== 1) {
            return false;
        }

        $alreadyPublished = ((int)$rc['is_published'] === 1);
        Database::query("
            UPDATE report_cards
            SET is_published = 1, is_locked = 1, status = 'PUBLISHED',
                published_by = COALESCE(published_by, ?), published_at = COALESCE(published_at, NOW()),
                issued_date = COALESCE(issued_date, CURDATE()), locked_at = COALESCE(locked_at, NOW()),
                updated_at = NOW()
            WHERE id = ? AND is_approved = 1
        ", [$publishedBy, $reportCardId]);

        if (!$alreadyPublished) {
            // Notify all linked parents of this student without duplicating
            $parentUsers = Database::fetchAll("
                SELECT DISTINCT u.id
                FROM student_parents sp
                JOIN parents p ON p.id = sp.parent_id
                JOIN users u ON u.id = p.user_id
                WHERE sp.student_id = ? AND u.status = 'active'
            ", [(int)$rc['student_id']]);

            foreach ($parentUsers as $pu) {
                Notification::sendToUser(
                    (int)$pu['id'],
                    "Academic Report Published: {$rc['first_name']} {$rc['last_name']}",
                    "{$rc['term_name']} ({$rc['year_name']}) official report card for {$rc['first_name']} is now available in Academic Reports.",
                    'success',
                    'fa-file-invoice',
                    '/parent/academics/report-card?child_id=' . (int)$rc['student_id'] . '&card_id=' . $reportCardId
                );
            }

            AcademicAuditLog::record('report_card_published', 'report_card', (string)$reportCardId, [
                'student_id'       => (int)$rc['student_id'],
                'class_id'         => (int)$rc['class_id'],
                'academic_year_id' => (int)$rc['academic_year_id'],
                'term_id'          => (int)$rc['term_id'],
            ]);
        }

        return true;
    }

    /**
     * Unpublish report card
     */
    public static function unpublish(int $reportCardId): bool
    {
        return Database::query("
            UPDATE report_cards
            SET is_published = 0, status = CASE WHEN is_approved = 1 THEN 'APPROVED' ELSE 'DRAFT' END, updated_at = NOW()
            WHERE id = ?
        ", [$reportCardId]) > 0;
    }

    /**
     * Get published & approved report cards for a student (for Parent Portal)
     */
    public static function getPublishedForStudent(int $studentId): array
    {
        return Database::fetchAll("
            SELECT rc.*, y.name as year_name, t.name as term_name, c.name as class_name, c.nickname as class_nickname
            FROM report_cards rc
            JOIN academic_years y ON y.id = rc.academic_year_id
            JOIN academic_terms t ON t.id = rc.term_id
            JOIN classes c ON c.id = rc.class_id
            WHERE rc.student_id = ? AND rc.is_approved = 1 AND rc.is_published = 1
            ORDER BY y.id DESC, t.term_number DESC
        ", [$studentId]);
    }
}
