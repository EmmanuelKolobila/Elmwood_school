<?php
/**
 * Academic Result, Workflow Approval, Locking & Correction Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class AcademicResult
{
    public const STATUS_LABELS = [
        'DRAFT'               => ['label' => 'Draft',               'badge' => 'bg-secondary-subtle text-secondary border'],
        'SUBMITTED'           => ['label' => 'Submitted',           'badge' => 'bg-info-subtle text-info-emphasis border border-info-subtle'],
        'LEAD_TEACHER_REVIEW' => ['label' => 'Lead Teacher Review', 'badge' => 'bg-primary-subtle text-primary border border-primary-subtle'],
        'ADMIN_REVIEW'        => ['label' => 'Admin Review',        'badge' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'],
        'APPROVED'            => ['label' => 'Approved',            'badge' => 'bg-success-subtle text-success border border-success-subtle'],
        'PUBLISHED'           => ['label' => 'Published',           'badge' => 'bg-success text-white'],
        'RETURNED'            => ['label' => 'Returned for Fix',    'badge' => 'bg-warning text-dark'],
        'REJECTED'            => ['label' => 'Rejected',            'badge' => 'bg-danger text-white'],
    ];

    /**
     * Get or initialize submission batch record for (class, subject, year, term)
     */
    public static function getOrCreateSubmission(
        int $classId,
        int $subjectId,
        int $yearId,
        int $termId,
        ?int $structureId = null,
        ?int $scaleSetId = null,
        ?int $userId = null
    ): array {
        $existing = Database::fetchOne("
            SELECT rs.*,
                   eu.first_name as entered_first, eu.last_name as entered_last,
                   su.first_name as submitted_first, su.last_name as submitted_last,
                   lu.first_name as lead_first, lu.last_name as lead_last,
                   au.first_name as admin_first, au.last_name as admin_last
            FROM result_submissions rs
            LEFT JOIN users eu ON eu.id = rs.entered_by_user_id
            LEFT JOIN users su ON su.id = rs.submitted_by_user_id
            LEFT JOIN users lu ON lu.id = rs.lead_reviewed_by_user_id
            LEFT JOIN users au ON au.id = rs.admin_reviewed_by_user_id
            WHERE rs.class_id = ? AND rs.subject_id = ? AND rs.academic_year_id = ? AND rs.term_id = ?
            LIMIT 1
        ", [$classId, $subjectId, $yearId, $termId]);

        if ($existing) {
            return $existing;
        }

        if (!$structureId) {
            $struct = AssessmentStructure::resolveForContext($classId, $subjectId, $yearId, $termId);
            $structureId = $struct ? (int)$struct['id'] : null;
        }
        if (!$scaleSetId) {
            $set = GradingScale::resolveSetForClass($classId);
            $scaleSetId = (int)($set['id'] ?? 1);
        }

        $code = sprintf('RES-%d-%d-%d-%d-%s', $yearId, $termId, $classId, $subjectId, strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)));
        Database::query("
            INSERT INTO result_submissions
            (submission_code, class_id, subject_id, academic_year_id, term_id, structure_id, grading_scale_set_id,
             workflow_status, is_locked, entered_by_user_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'DRAFT', 0, ?, NOW(), NOW())
        ", [$code, $classId, $subjectId, $yearId, $termId, $structureId, $scaleSetId, $userId]);

        $id = (int)Database::lastInsertId();
        return Database::fetchOne("SELECT * FROM result_submissions WHERE id = ?", [$id]);
    }

    /**
     * Load spreadsheet-style student roster + assessment components + entered marks for (class, subject, year, term)
     */
    public static function getEntryRoster(int $classId, int $subjectId, int $yearId, int $termId): array
    {
        $submission = Database::fetchOne("
            SELECT * FROM result_submissions
            WHERE class_id = ? AND subject_id = ? AND academic_year_id = ? AND term_id = ?
            LIMIT 1
        ", [$classId, $subjectId, $yearId, $termId]);

        // Use locked/stored structure if submission already has one, else resolve active
        $structure = null;
        if ($submission && !empty($submission['structure_id'])) {
            $structure = AssessmentStructure::find((int)$submission['structure_id']);
        }
        if (!$structure) {
            $structure = AssessmentStructure::resolveForContext($classId, $subjectId, $yearId, $termId);
        }

        $components = $structure ? array_values(array_filter(
            $structure['components'] ?? [],
            fn($c) => (int)$c['is_active'] === 1
        )) : [];

        $scaleSet = GradingScale::resolveSetForClass($classId);
        $gradingBands = $scaleSet['bands'] ?? GradingScale::all();

        $students = Database::fetchAll("
            SELECT s.id as student_id, s.student_id as student_code, s.first_name, s.last_name, s.photo,
                   ssr.id as subject_result_id, ssr.total_weighted_score, ssr.grade, ssr.remark,
                   ssr.teacher_remark, ssr.is_complete, ssr.workflow_status, ssr.is_locked
            FROM students s
            LEFT JOIN student_subject_results ssr
                   ON ssr.student_id = s.id AND ssr.subject_id = ? AND ssr.academic_year_id = ? AND ssr.term_id = ?
            WHERE s.current_class_id = ? AND s.status = 'Active'
            ORDER BY s.first_name ASC, s.last_name ASC
        ", [$subjectId, $yearId, $termId, $classId]);

        $resultIds = array_values(array_filter(array_map(fn($st) => (int)($st['subject_result_id'] ?? 0), $students)));
        $scoreMap = [];
        if (!empty($resultIds)) {
            $in = implode(',', $resultIds);
            $scoreRows = Database::fetchAll("SELECT * FROM student_assessment_scores WHERE subject_result_id IN ({$in})");
            foreach ($scoreRows as $sr) {
                $scoreMap[(int)$sr['subject_result_id']][(int)$sr['component_id']] = $sr;
            }
        }

        $completedCount = 0;
        $missingCount = 0;

        foreach ($students as &$st) {
            $rid = (int)($st['subject_result_id'] ?? 0);
            $st['scores'] = $rid > 0 ? ($scoreMap[$rid] ?? []) : [];
            if ((int)($st['is_complete'] ?? 0) === 1) {
                $completedCount++;
            } else {
                $missingCount++;
            }
        }

        return [
            'submission'      => $submission,
            'structure'       => $structure,
            'components'      => $components,
            'scale_set'       => $scaleSet,
            'grading_bands'   => $gradingBands,
            'students'        => $students,
            'total_students'  => count($students),
            'completed_count' => $completedCount,
            'missing_count'   => $missingCount,
        ];
    }

    /**
     * Validate and save student component marks (as DRAFT or SUBMITTED)
     * Automatically calculates Weighted Contribution and Final Total + Grade server-side
     */
    public static function saveMarks(
        int $classId,
        int $subjectId,
        int $yearId,
        int $termId,
        array $marksInput,
        array $remarksInput,
        int $actorUserId,
        string $actorRole,
        bool $submitForReview = false
    ): array {
        $structure = AssessmentStructure::resolveForContext($classId, $subjectId, $yearId, $termId);
        if (!$structure) {
            return ['success' => false, 'message' => 'No active published assessment structure configured for this class/subject/term. Ask the administrator to publish an assessment configuration.'];
        }

        $components = array_values(array_filter($structure['components'] ?? [], fn($c) => (int)$c['is_active'] === 1));
        if (empty($components)) {
            return ['success' => false, 'message' => 'Assessment structure has no active components.'];
        }

        $submission = self::getOrCreateSubmission($classId, $subjectId, $yearId, $termId, (int)$structure['id'], null, $actorUserId);
        if ((int)$submission['is_locked'] === 1 || in_array($submission['workflow_status'], ['APPROVED', 'PUBLISHED'], true)) {
            return ['success' => false, 'message' => 'Results are locked/approved and cannot be modified directly. Submit a Correction Request instead.'];
        }

        $scaleSet = GradingScale::resolveSetForClass($classId);
        $scaleSetId = (int)($scaleSet['id'] ?? 1);
        $gradingBands = $scaleSet['bands'] ?? GradingScale::all();

        $activeStudents = Database::fetchAll("SELECT id, student_id, first_name, last_name FROM students WHERE current_class_id = ? AND status = 'Active'", [$classId]);
        $studentById = [];
        foreach ($activeStudents as $st) {
            $studentById[(int)$st['id']] = $st;
        }

        // Validate all submitted marks first before persisting
        $errors = [];
        foreach ($marksInput as $sidRaw => $compScores) {
            $sid = (int)$sidRaw;
            if (!isset($studentById[$sid])) {
                continue;
            }
            $sName = $studentById[$sid]['first_name'] . ' ' . $studentById[$sid]['last_name'];
            foreach ($components as $comp) {
                $cid = (int)$comp['id'];
                $rawVal = $compScores[$cid] ?? '';
                if ($rawVal === '' || $rawVal === null) {
                    continue;
                }
                if (!is_numeric($rawVal)) {
                    $errors[] = "{$sName} ({$comp['name']}): score must be numeric.";
                    continue;
                }
                $num = (float)$rawVal;
                $max = (float)$comp['max_raw_mark'];
                $min = (float)$comp['min_raw_mark'];
                if ($num < 0 || $num < $min) {
                    $errors[] = "{$sName} ({$comp['name']}): score {$num} cannot be below minimum {$min}.";
                }
                if ($num > $max) {
                    $errors[] = "{$sName} ({$comp['name']}): score {$num} exceeds maximum {$max}.";
                }
                if ((int)$comp['allow_decimal'] === 0 && floor($num) != $num) {
                    $errors[] = "{$sName} ({$comp['name']}): decimals are not allowed for this component.";
                }
            }
        }

        if (!empty($errors)) {
            return ['success' => false, 'message' => implode(' | ', array_slice($errors, 0, 5)), 'errors' => $errors];
        }

        $targetStatus = 'DRAFT';
        if ($submitForReview) {
            // Determine next workflow status based on actor role
            $normRole = Teacher::normalizeRole($actorRole);
            if (in_array($normRole, ['teaching_assistant'], true)) {
                $targetStatus = 'SUBMITTED';
            } elseif (in_array($normRole, ['lead_teacher'], true)) {
                $targetStatus = 'ADMIN_REVIEW';
            } else {
                $targetStatus = 'ADMIN_REVIEW';
            }
        }

        $db = Database::getConnection();
        $db->beginTransaction();
        try {
            $savedCount = 0;
            $incompleteStudents = [];

            foreach ($studentById as $sid => $stInfo) {
                $compScores = $marksInput[$sid] ?? [];
                $teacherRemark = isset($remarksInput[$sid]) ? trim((string)$remarksInput[$sid]) : null;

                $existingRes = Database::fetchOne("
                    SELECT * FROM student_subject_results
                    WHERE student_id = ? AND subject_id = ? AND academic_year_id = ? AND term_id = ?
                    LIMIT 1
                ", [$sid, $subjectId, $yearId, $termId]);

                $totalWeighted = 0.00;
                $allCompulsoryFilled = true;
                $anyScoreEntered = false;
                $computedComponents = [];

                foreach ($components as $comp) {
                    $cid = (int)$comp['id'];
                    $rawInput = $compScores[$cid] ?? null;
                    $hasVal = ($rawInput !== null && $rawInput !== '');
                    $rawScore = $hasVal ? round((float)$rawInput, 2) : null;

                    if ($hasVal) {
                        $anyScoreEntered = true;
                    } elseif ((int)$comp['is_compulsory'] === 1) {
                        $allCompulsoryFilled = false;
                    }

                    $weighted = ($rawScore !== null && (int)$comp['include_in_final'] === 1)
                        ? AssessmentStructure::calculateWeightedContribution($rawScore, (float)$comp['max_raw_mark'], (float)$comp['weight_percentage'])
                        : 0.00;

                    if ((int)$comp['include_in_final'] === 1) {
                        $totalWeighted += $weighted;
                    }

                    $computedComponents[] = [
                        'component_id'      => $cid,
                        'component_name'    => $comp['name'],
                        'raw_score'         => $rawScore,
                        'max_raw_mark'      => (float)$comp['max_raw_mark'],
                        'weight_percentage' => (float)$comp['weight_percentage'],
                        'weighted_score'    => $weighted,
                    ];
                }

                if (!$anyScoreEntered && !$existingRes) {
                    $incompleteStudents[] = $stInfo['first_name'] . ' ' . $stInfo['last_name'];
                    continue;
                }

                $totalWeighted = round($totalWeighted, 2);
                $gradeInfo = GradingScale::getGradeForScore($totalWeighted, $scaleSetId, $gradingBands);
                $grade = $gradeInfo['grade'] ?? 'F';
                $gradePoint = (float)($gradeInfo['grade_point'] ?? 0);
                $remarkDesc = $gradeInfo['description'] ?? '';
                $isComplete = ($anyScoreEntered && $allCompulsoryFilled) ? 1 : 0;
                if (!$isComplete) {
                    $incompleteStudents[] = $stInfo['first_name'] . ' ' . $stInfo['last_name'];
                }

                if ($existingRes) {
                    $resId = (int)$existingRes['id'];
                    $db->prepare("
                        UPDATE student_subject_results
                        SET submission_id = ?, structure_id = ?, grading_scale_set_id = ?,
                            total_weighted_score = ?, grade = ?, grade_point = ?, remark = ?,
                            teacher_remark = COALESCE(?, teacher_remark),
                            is_complete = ?, workflow_status = ?, updated_at = NOW()
                        WHERE id = ?
                    ")->execute([
                        (int)$submission['id'], (int)$structure['id'], $scaleSetId,
                        $totalWeighted, $grade, $gradePoint, $remarkDesc,
                        $teacherRemark !== '' ? $teacherRemark : null,
                        $isComplete, $targetStatus, $resId
                    ]);
                } else {
                    $db->prepare("
                        INSERT INTO student_subject_results
                        (submission_id, student_id, class_id, subject_id, academic_year_id, term_id,
                         structure_id, grading_scale_set_id, total_weighted_score, grade, grade_point, remark,
                         teacher_remark, is_complete, workflow_status, is_locked, entered_by_user_id, created_at, updated_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, NOW(), NOW())
                    ")->execute([
                        (int)$submission['id'], $sid, $classId, $subjectId, $yearId, $termId,
                        (int)$structure['id'], $scaleSetId, $totalWeighted, $grade, $gradePoint, $remarkDesc,
                        $teacherRemark !== '' ? $teacherRemark : null,
                        $isComplete, $targetStatus, $actorUserId
                    ]);
                    $resId = (int)$db->lastInsertId();
                }

                $scoreStmt = $db->prepare("
                    INSERT INTO student_assessment_scores
                    (subject_result_id, student_id, component_id, component_name, raw_score, max_raw_mark,
                     weight_percentage, weighted_score, entered_by_user_id, updated_by_user_id, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE
                        component_name = VALUES(component_name),
                        raw_score = VALUES(raw_score),
                        max_raw_mark = VALUES(max_raw_mark),
                        weight_percentage = VALUES(weight_percentage),
                        weighted_score = VALUES(weighted_score),
                        updated_by_user_id = VALUES(updated_by_user_id),
                        updated_at = NOW()
                ");

                foreach ($computedComponents as $cc) {
                    $scoreStmt->execute([
                        $resId, $sid, $cc['component_id'], $cc['component_name'],
                        $cc['raw_score'], $cc['max_raw_mark'], $cc['weight_percentage'], $cc['weighted_score'],
                        $actorUserId, $actorUserId
                    ]);
                }

                $savedCount++;
            }

            if ($submitForReview && !empty($incompleteStudents)) {
                $db->rollBack();
                return [
                    'success' => false,
                    'message' => 'Cannot submit yet: ' . count($incompleteStudents) . ' student(s) still have missing compulsory marks (' . implode(', ', array_slice($incompleteStudents, 0, 3)) . '). Save as Draft first or complete all marks.'
                ];
            }

            // Update submission header
            $subSql = "UPDATE result_submissions SET workflow_status = ?, structure_id = ?, grading_scale_set_id = ?, structure_snapshot = ?, grading_snapshot = ?, updated_at = NOW()";
            $subParams = [$targetStatus, (int)$structure['id'], $scaleSetId, json_encode($components), json_encode($gradingBands)];
            if ($submitForReview) {
                $subSql .= ", submitted_by_user_id = ?, submitted_at = NOW()";
                $subParams[] = $actorUserId;
            }
            $subSql .= " WHERE id = ?";
            $subParams[] = (int)$submission['id'];
            $db->prepare($subSql)->execute($subParams);

            if ($submitForReview) {
                self::logApprovalStep((int)$submission['id'], $submission['workflow_status'], $targetStatus, 'results_submitted', $actorUserId, $actorRole, 'Results submitted for review');
                self::dispatchWorkflowNotification((int)$submission['id'], $targetStatus, $classId, $subjectId, $yearId, $termId);
            }

            $db->commit();

            AcademicAuditLog::record($submitForReview ? 'results_submitted' : 'results_draft_saved', 'result_submission', (string)$submission['id'], [
                'class_id'         => $classId,
                'subject_id'       => $subjectId,
                'academic_year_id' => $yearId,
                'term_id'          => $termId,
                'new_value'        => ['students_saved' => $savedCount, 'status' => $targetStatus],
            ]);

            return [
                'success'       => true,
                'saved_count'   => $savedCount,
                'status'        => $targetStatus,
                'submission_id' => (int)$submission['id'],
            ];
        } catch (\Throwable $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Error saving results: ' . $e->getMessage()];
        }
    }

    /**
     * Validate uploaded Excel/CSV rows against class students and active components without saving
     */
    public static function validateSpreadsheetImport(int $classId, int $subjectId, int $yearId, int $termId, array $rows): array
    {
        if (count($rows) < 2) {
            return ['success' => false, 'message' => 'Uploaded spreadsheet has no student data rows.'];
        }

        $roster = self::getEntryRoster($classId, $subjectId, $yearId, $termId);
        $components = $roster['components'];
        if (empty($components)) {
            return ['success' => false, 'message' => 'No active assessment components configured for this class/subject.'];
        }

        $headers = array_map(fn($h) => strtolower(trim((string)$h)), $rows[0]);
        $studentIdCol = null;
        $compColMap = [];

        foreach ($headers as $idx => $h) {
            if (in_array($h, ['student id', 'student_id', 'student code', 'id'], true)) {
                $studentIdCol = $idx;
            }
            foreach ($components as $c) {
                $cName = strtolower(trim($c['name']));
                $cCode = strtolower(trim((string)($c['code'] ?? '')));
                if ($h === $cName || ($cCode !== '' && $h === $cCode) || str_starts_with($h, $cName)) {
                    $compColMap[(int)$c['id']] = $idx;
                }
            }
        }

        if ($studentIdCol === null) {
            return ['success' => false, 'message' => 'Missing required "Student ID" column header in spreadsheet. Download the template to see exact column headers.'];
        }
        if (empty($compColMap)) {
            return ['success' => false, 'message' => 'None of the assessment component columns matched the active structure (' . implode(', ', array_column($components, 'name')) . ').'];
        }

        $studentsByCode = [];
        foreach ($roster['students'] as $st) {
            $studentsByCode[strtoupper(trim($st['student_code']))] = $st;
        }

        $seenCodes = [];
        $previewRows = [];
        $validMarksMap = [];
        $errorCount = 0;

        for ($r = 1; $r < count($rows); $r++) {
            $row = $rows[$r];
            $code = strtoupper(trim((string)($row[$studentIdCol] ?? '')));
            if ($code === '') {
                continue;
            }

            $rowErrors = [];
            if (isset($seenCodes[$code])) {
                $rowErrors[] = "Duplicate student ID {$code} on row " . ($r + 1);
            }
            $seenCodes[$code] = true;

            $student = $studentsByCode[$code] ?? null;
            if (!$student) {
                $rowErrors[] = "Student ID {$code} does not belong to this class.";
            }

            $scores = [];
            $totalPreview = 0.00;
            foreach ($components as $comp) {
                $cid = (int)$comp['id'];
                if (!isset($compColMap[$cid])) {
                    continue;
                }
                $colIdx = $compColMap[$cid];
                $rawStr = trim((string)($row[$colIdx] ?? ''));
                if ($rawStr === '') {
                    if ((int)$comp['is_compulsory'] === 1) {
                        $rowErrors[] = "Missing mark for {$comp['name']}";
                    }
                    $scores[$cid] = '';
                    continue;
                }
                if (!is_numeric($rawStr)) {
                    $rowErrors[] = "{$comp['name']}: '{$rawStr}' is not numeric";
                    $scores[$cid] = $rawStr;
                    continue;
                }
                $num = (float)$rawStr;
                $max = (float)$comp['max_raw_mark'];
                $min = (float)$comp['min_raw_mark'];
                if ($num < 0 || $num < $min || $num > $max) {
                    $rowErrors[] = "{$comp['name']}: {$num} out of bounds ({$min}-{$max})";
                }
                $scores[$cid] = $num;
                if ((int)$comp['include_in_final'] === 1) {
                    $totalPreview += AssessmentStructure::calculateWeightedContribution($num, $max, (float)$comp['weight_percentage']);
                }
            }

            if (!empty($rowErrors)) {
                $errorCount++;
            } elseif ($student) {
                $validMarksMap[(int)$student['student_id']] = $scores;
            }

            $previewRows[] = [
                'row_num'      => $r + 1,
                'student_code' => $code,
                'student_name' => $student ? ($student['first_name'] . ' ' . $student['last_name']) : 'Unknown Student',
                'scores'       => $scores,
                'total'        => round($totalPreview, 2),
                'errors'       => $rowErrors,
                'valid'        => empty($rowErrors),
            ];
        }

        return [
            'success'         => true,
            'components'      => $components,
            'preview_rows'    => $previewRows,
            'valid_marks_map' => $validMarksMap,
            'error_count'     => $errorCount,
            'valid_count'     => count($validMarksMap),
        ];
    }

    /**
     * Workflow transitions: Lead Teacher Review -> Admin Review -> Approved -> Locked / Returned / Rejected
     */
    public static function transitionWorkflow(int $submissionId, string $action, int $actorUserId, string $actorRole, ?string $comment = null): array
    {
        if ($actorRole === 'teaching_assistant') {
            return ['success' => false, 'message' => 'Teaching assistants cannot review, approve, lock, or reject results.'];
        }
        if (in_array($action, ['admin_approve', 'lock', 'reject'], true) && !in_array($actorRole, ['super_admin', 'admin', 'principal', 'head_teacher', 'primary_coordinator', 'eyfs_head'], true)) {
            return ['success' => false, 'message' => 'Only Academic Administrators or Principals may perform final result approval/locking.'];
        }

        $sub = Database::fetchOne("SELECT * FROM result_submissions WHERE id = ?", [$submissionId]);
        if (!$sub) {
            return ['success' => false, 'message' => 'Result submission not found.'];
        }

        $oldStatus = $sub['workflow_status'];
        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            $newStatus = $oldStatus;
            $updateFields = ['updated_at = NOW()'];
            $params = [];

            switch ($action) {
                case 'lead_approve':
                    if (!in_array($oldStatus, ['SUBMITTED', 'LEAD_TEACHER_REVIEW', 'DRAFT', 'RETURNED'], true)) {
                        throw new \RuntimeException("Cannot forward from status {$oldStatus}.");
                    }
                    $newStatus = 'ADMIN_REVIEW';
                    $updateFields[] = 'workflow_status = ?';
                    $updateFields[] = 'lead_reviewed_by_user_id = ?';
                    $updateFields[] = 'lead_reviewed_at = NOW()';
                    $updateFields[] = 'lead_comment = ?';
                    array_push($params, $newStatus, $actorUserId, $comment);
                    break;

                case 'admin_approve':
                    $newStatus = 'APPROVED';
                    $updateFields[] = 'workflow_status = ?';
                    $updateFields[] = 'admin_reviewed_by_user_id = ?';
                    $updateFields[] = 'admin_reviewed_at = NOW()';
                    $updateFields[] = 'admin_comment = ?';
                    $updateFields[] = 'approved_by_user_id = ?';
                    $updateFields[] = 'approved_at = NOW()';
                    array_push($params, $newStatus, $actorUserId, $comment, $actorUserId);
                    break;

                case 'lock':
                    if (!in_array($oldStatus, ['APPROVED', 'PUBLISHED'], true)) {
                        throw new \RuntimeException('Only approved results can be locked.');
                    }
                    $updateFields[] = 'is_locked = 1';
                    $updateFields[] = 'locked_by_user_id = ?';
                    $updateFields[] = 'locked_at = NOW()';
                    array_push($params, $actorUserId);
                    break;

                case 'return':
                    $newStatus = 'RETURNED';
                    $updateFields[] = 'workflow_status = ?';
                    $updateFields[] = 'is_locked = 0';
                    $updateFields[] = 'rejection_reason = ?';
                    array_push($params, $newStatus, $comment ?: 'Returned for correction');
                    break;

                case 'reject':
                    $newStatus = 'REJECTED';
                    $updateFields[] = 'workflow_status = ?';
                    $updateFields[] = 'is_locked = 0';
                    $updateFields[] = 'rejection_reason = ?';
                    array_push($params, $newStatus, $comment ?: 'Rejected by reviewer');
                    break;

                default:
                    throw new \RuntimeException('Invalid workflow action.');
            }

            $params[] = $submissionId;
            $db->prepare("UPDATE result_submissions SET " . implode(', ', $updateFields) . " WHERE id = ?")->execute($params);

            // Propagate status/lock to student_subject_results
            if ($action === 'lock') {
                $db->prepare("UPDATE student_subject_results SET is_locked = 1, updated_at = NOW() WHERE submission_id = ?")->execute([$submissionId]);
            } elseif ($action === 'admin_approve') {
                $db->prepare("UPDATE student_subject_results SET workflow_status = 'APPROVED', approved_by_user_id = ?, approved_at = NOW(), updated_at = NOW() WHERE submission_id = ?")->execute([$actorUserId, $submissionId]);
            } else {
                $db->prepare("UPDATE student_subject_results SET workflow_status = ?, is_locked = 0, reviewed_by_user_id = ?, updated_at = NOW() WHERE submission_id = ?")->execute([$newStatus, $actorUserId, $submissionId]);
            }

            self::logApprovalStep($submissionId, $oldStatus, $newStatus, $action, $actorUserId, $actorRole, $comment);
            self::dispatchWorkflowNotification($submissionId, $newStatus, (int)$sub['class_id'], (int)$sub['subject_id'], (int)$sub['academic_year_id'], (int)$sub['term_id'], $comment);

            $db->commit();

            AcademicAuditLog::record('result_workflow_' . $action, 'result_submission', (string)$submissionId, [
                'class_id'         => (int)$sub['class_id'],
                'subject_id'       => (int)$sub['subject_id'],
                'academic_year_id' => (int)$sub['academic_year_id'],
                'term_id'          => (int)$sub['term_id'],
                'previous_value'   => ['status' => $oldStatus, 'is_locked' => $sub['is_locked']],
                'new_value'        => ['status' => $newStatus, 'is_locked' => ($action === 'lock' ? 1 : $sub['is_locked'])],
                'reason'           => $comment,
            ]);

            return ['success' => true, 'status' => $newStatus];
        } catch (\Throwable $e) {
            $db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Teacher submits a formal Correction Request for a locked/approved score
     */
    public static function createCorrectionRequest(array $data): array
    {
        $resultId = (int)$data['subject_result_id'];
        $componentId = (int)$data['component_id'];
        $requestedScore = round((float)$data['requested_raw_score'], 2);
        $reason = trim((string)($data['reason'] ?? ''));

        if ($reason === '') {
            return ['success' => false, 'message' => 'A detailed reason is required to request a score correction.'];
        }

        $res = Database::fetchOne("SELECT * FROM student_subject_results WHERE id = ?", [$resultId]);
        $score = Database::fetchOne("SELECT * FROM student_assessment_scores WHERE subject_result_id = ? AND component_id = ?", [$resultId, $componentId]);

        if (!$res || !$score) {
            return ['success' => false, 'message' => 'Target student result component not found.'];
        }

        $max = (float)$score['max_raw_mark'];
        if ($requestedScore < 0 || $requestedScore > $max) {
            return ['success' => false, 'message' => "Requested mark {$requestedScore} must be between 0 and {$max}."];
        }

        $code = 'COR-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        Database::query("
            INSERT INTO result_correction_requests
            (request_code, subject_result_id, student_id, class_id, subject_id, academic_year_id, term_id,
             component_id, component_name, original_raw_score, requested_raw_score, original_total_score,
             reason, requested_by_user_id, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING_LEAD', NOW(), NOW())
        ", [
            $code, $resultId, (int)$res['student_id'], (int)$res['class_id'], (int)$res['subject_id'],
            (int)$res['academic_year_id'], (int)$res['term_id'], $componentId, $score['component_name'],
            $score['raw_score'], $requestedScore, $res['total_weighted_score'], $reason, (int)$data['requested_by_user_id']
        ]);

        $reqId = (int)Database::lastInsertId();
        AcademicAuditLog::record('result_correction_requested', 'result_correction_request', (string)$reqId, [
            'student_id'       => (int)$res['student_id'],
            'class_id'         => (int)$res['class_id'],
            'subject_id'       => (int)$res['subject_id'],
            'academic_year_id' => (int)$res['academic_year_id'],
            'term_id'          => (int)$res['term_id'],
            'previous_value'   => ['component' => $score['component_name'], 'raw_score' => $score['raw_score']],
            'new_value'        => ['requested_raw_score' => $requestedScore],
            'reason'           => $reason,
        ]);

        return ['success' => true, 'id' => $reqId, 'request_code' => $code];
    }

    /**
     * Lead Teacher endorses or rejects a correction request; Admin gives final approval & applies audited score update
     */
    public static function processCorrectionRequest(int $requestId, string $decision, int $actorUserId, string $actorRole, ?string $notes = null): array
    {
        $req = Database::fetchOne("SELECT * FROM result_correction_requests WHERE id = ?", [$requestId]);
        if (!$req) {
            return ['success' => false, 'message' => 'Correction request not found.'];
        }

        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            if ($decision === 'lead_endorse') {
                Database::query("
                    UPDATE result_correction_requests
                    SET status = 'PENDING_ADMIN', lead_reviewed_by_user_id = ?, lead_reviewed_at = NOW(), lead_notes = ?, updated_at = NOW()
                    WHERE id = ?
                ", [$actorUserId, $notes, $requestId]);

                Notification::sendToRoles(['super_admin'], "Result Correction Endorsed: {$req['request_code']}", "Lead teacher endorsed correction request {$req['request_code']} for administrative approval.", 'warning', 'fa-pen-to-square', '/admin/academic/approvals');
            } elseif ($decision === 'admin_approve') {
                // Update component score, recalculate weighted score & total subject result
                $scoreRow = Database::fetchOne("SELECT * FROM student_assessment_scores WHERE subject_result_id = ? AND component_id = ?", [$req['subject_result_id'], $req['component_id']]);
                if (!$scoreRow) {
                    throw new \RuntimeException('Original score component missing.');
                }

                $newWeighted = AssessmentStructure::calculateWeightedContribution(
                    (float)$req['requested_raw_score'],
                    (float)$scoreRow['max_raw_mark'],
                    (float)$scoreRow['weight_percentage']
                );

                $db->prepare("
                    UPDATE student_assessment_scores
                    SET raw_score = ?, weighted_score = ?, updated_by_user_id = ?, updated_at = NOW()
                    WHERE id = ?
                ")->execute([$req['requested_raw_score'], $newWeighted, $actorUserId, $scoreRow['id']]);

                // Recompute total weighted score on student_subject_results
                $newTotal = (float)Database::fetchColumn("
                    SELECT COALESCE(SUM(weighted_score), 0.00) FROM student_assessment_scores WHERE subject_result_id = ?
                ", [$req['subject_result_id']]);
                $newTotal = round($newTotal, 2);

                $resRow = Database::fetchOne("SELECT * FROM student_subject_results WHERE id = ?", [$req['subject_result_id']]);
                $scaleSetId = $resRow['grading_scale_set_id'] ? (int)$resRow['grading_scale_set_id'] : null;
                $gradeInfo = GradingScale::getGradeForScore($newTotal, $scaleSetId);

                $db->prepare("
                    UPDATE student_subject_results
                    SET total_weighted_score = ?, grade = ?, grade_point = ?, remark = ?, updated_at = NOW()
                    WHERE id = ?
                ")->execute([$newTotal, $gradeInfo['grade'], $gradeInfo['grade_point'], $gradeInfo['description'], $req['subject_result_id']]);

                $db->prepare("
                    UPDATE result_correction_requests
                    SET status = 'APPROVED', requested_total_score = ?, admin_reviewed_by_user_id = ?, admin_reviewed_at = NOW(), admin_notes = ?, updated_at = NOW()
                    WHERE id = ?
                ")->execute([$newTotal, $actorUserId, $notes, $requestId]);

                AcademicAuditLog::record('result_correction_approved', 'student_subject_result', (string)$req['subject_result_id'], [
                    'student_id'       => (int)$req['student_id'],
                    'class_id'         => (int)$req['class_id'],
                    'subject_id'       => (int)$req['subject_id'],
                    'academic_year_id' => (int)$req['academic_year_id'],
                    'term_id'          => (int)$req['term_id'],
                    'previous_value'   => ['component' => $req['component_name'], 'raw_score' => $req['original_raw_score'], 'total' => $req['original_total_score']],
                    'new_value'        => ['component' => $req['component_name'], 'raw_score' => $req['requested_raw_score'], 'total' => $newTotal],
                    'reason'           => $req['reason'] . ($notes ? " | Admin note: {$notes}" : ''),
                ]);
            } elseif ($decision === 'reject') {
                $db->prepare("
                    UPDATE result_correction_requests
                    SET status = 'REJECTED', admin_reviewed_by_user_id = ?, admin_reviewed_at = NOW(), admin_notes = ?, updated_at = NOW()
                    WHERE id = ?
                ")->execute([$actorUserId, $notes ?: 'Correction request rejected', $requestId]);
            }

            $db->commit();
            return ['success' => true];
        } catch (\Throwable $e) {
            $db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private static function logApprovalStep(int $submissionId, ?string $from, string $to, string $action, int $actorUserId, string $actorRole, ?string $comment = null): void
    {
        Database::query("
            INSERT INTO result_approvals (submission_id, from_status, to_status, action, actor_user_id, actor_role, comment, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ", [$submissionId, $from, $to, $action, $actorUserId, $actorRole, $comment]);
    }

    private static function dispatchWorkflowNotification(int $submissionId, string $status, int $classId, int $subjectId, int $yearId, int $termId, ?string $comment = null): void
    {
        $class = SchoolClass::find($classId);
        $subject = Subject::find($subjectId);
        $cName = $class ? $class['name'] : "Class #{$classId}";
        $sName = $subject ? $subject['name'] : "Subject #{$subjectId}";

        if ($status === 'SUBMITTED') {
            // Notify Lead Teachers for this class & subject
            $leads = Database::fetchAll("
                SELECT DISTINCT u.id
                FROM teacher_subjects ts
                JOIN teachers t ON t.id = ts.teacher_id
                JOIN users u ON u.id = t.user_id
                WHERE ts.class_id = ? AND ts.subject_id = ? AND ts.academic_year_id = ? AND ts.is_lead_teacher = 1
            ", [$classId, $subjectId, $yearId]);
            foreach ($leads as $l) {
                Notification::sendToUser((int)$l['id'], "Results Submitted for Lead Review", "{$sName} ({$cName}) marks have been submitted for your Lead Teacher review.", 'info', 'fa-clipboard-check', '/teacher/results');
            }
        } elseif ($status === 'ADMIN_REVIEW') {
            Notification::sendToRoles(['super_admin', 'principal'], "Results Ready for Admin Approval", "{$sName} ({$cName}) results are awaiting Administrative Approval.", 'info', 'fa-stamp', '/admin/academic/approvals');
        } elseif ($status === 'RETURNED' || $status === 'REJECTED') {
            $sub = Database::fetchOne("SELECT entered_by_user_id, submitted_by_user_id FROM result_submissions WHERE id = ?", [$submissionId]);
            $targetUid = $sub['submitted_by_user_id'] ?? $sub['entered_by_user_id'] ?? null;
            if ($targetUid) {
                Notification::sendToUser((int)$targetUid, "Results {$status}: {$sName} ({$cName})", "Action required: " . ($comment ?: 'Please review and resubmit marks.'), 'warning', 'fa-triangle-exclamation', "/teacher/results?class_id={$classId}&subject_id={$subjectId}&term_id={$termId}");
            }
        } elseif ($status === 'APPROVED') {
            $sub = Database::fetchOne("SELECT entered_by_user_id, submitted_by_user_id FROM result_submissions WHERE id = ?", [$submissionId]);
            $targetUid = $sub['submitted_by_user_id'] ?? $sub['entered_by_user_id'] ?? null;
            if ($targetUid) {
                Notification::sendToUser((int)$targetUid, "Results Approved: {$sName} ({$cName})", "Your submitted marks have been officially approved by Administration.", 'success', 'fa-circle-check', "/teacher/results");
            }
        }
    }

    /**
     * List submissions for Admin Results Management & Approval Queue
     */
    public static function listSubmissions(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['academic_year_id'])) {
            $where[] = 'rs.academic_year_id = ?';
            $params[] = (int)$filters['academic_year_id'];
        }
        if (!empty($filters['term_id'])) {
            $where[] = 'rs.term_id = ?';
            $params[] = (int)$filters['term_id'];
        }
        if (!empty($filters['class_id'])) {
            $where[] = 'rs.class_id = ?';
            $params[] = (int)$filters['class_id'];
        }
        if (!empty($filters['subject_id'])) {
            $where[] = 'rs.subject_id = ?';
            $params[] = (int)$filters['subject_id'];
        }
        if (!empty($filters['workflow_status'])) {
            $where[] = 'rs.workflow_status = ?';
            $params[] = $filters['workflow_status'];
        }

        return Database::fetchAll("
            SELECT rs.*,
                   c.name as class_name, c.nickname as class_nickname,
                   d.name as department_name,
                   s.name as subject_name, s.code as subject_code,
                   ay.name as year_name, t.name as term_name,
                   su.first_name as submitted_first, su.last_name as submitted_last,
                   lu.first_name as lead_first, lu.last_name as lead_last,
                   au.first_name as approved_first, au.last_name as approved_last,
                   (SELECT COUNT(*) FROM student_subject_results ssr WHERE ssr.submission_id = rs.id AND ssr.is_complete = 1) as completed_students,
                   (SELECT COUNT(*) FROM students st WHERE st.current_class_id = rs.class_id AND st.status = 'Active') as total_students
            FROM result_submissions rs
            JOIN classes c ON c.id = rs.class_id
            JOIN departments d ON d.id = c.department_id
            JOIN subjects s ON s.id = rs.subject_id
            JOIN academic_years ay ON ay.id = rs.academic_year_id
            JOIN academic_terms t ON t.id = rs.term_id
            LEFT JOIN users su ON su.id = rs.submitted_by_user_id
            LEFT JOIN users lu ON lu.id = rs.lead_reviewed_by_user_id
            LEFT JOIN users au ON au.id = rs.approved_by_user_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY FIELD(rs.workflow_status, 'SUBMITTED', 'LEAD_TEACHER_REVIEW', 'ADMIN_REVIEW', 'RETURNED', 'DRAFT', 'APPROVED', 'PUBLISHED', 'REJECTED'), rs.updated_at DESC
        ", $params);
    }
}
