<?php
use App\Helpers\View;

$subjects = $reportCard['subjects'] ?? [];
$attTotal = (int)($reportCard['attendance_total'] ?? 0);
$attPresent = (int)($reportCard['attendance_present'] ?? 0);
$attRate = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($title ?? 'Official Term Report Card | Elmwood International School') ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background-color: #f4f5f7;
            font-family: 'Poppins', sans-serif;
            color: #1f2937;
            margin: 0;
            padding: 30px 15px;
        }

        .report-page {
            max-width: 920px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
            position: relative;
            border: 2px solid #5d7936;
        }

        /* School Header */
        .school-header {
            text-align: center;
            border-bottom: 2px double #5d7936;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .school-name {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            color: #5d7936;
            font-size: 1.85rem;
            letter-spacing: 0.04em;
            margin-bottom: 4px;
        }

        .school-motto {
            font-style: italic;
            color: #4b5563;
            font-size: 0.9rem;
            margin-bottom: 6px;
        }

        .school-contacts {
            font-size: 0.8rem;
            color: #6b7280;
        }

        .report-title-banner {
            background-color: #5d7936;
            color: #ffffff;
            text-align: center;
            padding: 8px 15px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 1.05rem;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        /* Student Metadata Table */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: #fafaea;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            overflow: hidden;
        }

        .meta-table td {
            padding: 8px 14px;
            font-size: 0.85rem;
            border: 1px solid #e5e7eb;
        }

        .meta-label {
            font-weight: 600;
            color: #5d7936;
            width: 18%;
        }

        .meta-val {
            color: #111827;
            font-weight: 500;
            width: 32%;
        }

        /* Attendance Strip */
        .attendance-strip {
            display: flex;
            background: #ffffff;
            border: 1px solid #5d7936;
            border-radius: 6px;
            padding: 10px 16px;
            margin-bottom: 20px;
            justify-content: space-around;
            text-align: center;
        }

        .att-item-num {
            font-size: 1.2rem;
            font-weight: 700;
            color: #5d7936;
        }

        .att-item-label {
            font-size: 0.75rem;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Performance Table */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .results-table th {
            background-color: #5d7936;
            color: #ffffff;
            padding: 9px 12px;
            font-size: 0.82rem;
            font-weight: 600;
            text-align: left;
            border: 1px solid #4d642c;
        }

        .results-table td {
            padding: 9px 12px;
            font-size: 0.85rem;
            border: 1px solid #d1d5db;
        }

        .results-table tr:nth-child(even) {
            background-color: #fafaea;
        }

        .grade-pill {
            display: inline-block;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.82rem;
            min-width: 30px;
            text-align: center;
        }

        .grade-a { background: #dcfce7; color: #166534; }
        .grade-b { background: #e0f2fe; color: #075985; }
        .grade-c { background: #fef9c3; color: #854d0e; }
        .grade-d { background: #fee2e2; color: #991b1b; }

        /* Comments Box */
        .comments-section {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 14px 18px;
            margin-bottom: 16px;
            background: #ffffff;
        }

        .comments-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: #5d7936;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .comments-body {
            font-size: 0.88rem;
            line-height: 1.5;
            color: #374151;
            min-height: 48px;
        }

        /* Signatures Strip */
        .signatures-row {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 15px;
        }

        .sig-block {
            width: 45%;
            text-align: center;
            border-top: 1px dashed #9ca3af;
            padding-top: 8px;
            font-size: 0.85rem;
            color: #4b5563;
        }

        /* Floating action buttons */
        .actions-bar {
            max-width: 920px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .actions-bar {
                display: none !important;
            }
            .report-page {
                box-shadow: none;
                border: 1.5px solid #5d7936;
                padding: 25px 30px;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Actions Bar (Hidden on print) -->
    <div class="actions-bar">
        <button onclick="window.print()" class="btn btn-primary px-3 shadow-sm" style="background: #5d7936; border-color: #5d7936;">
            <i class="fa-solid fa-print me-1"></i> Print / Save PDF
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-3">
            <i class="fa-solid fa-times me-1"></i> Close
        </button>
    </div>

    <!-- Official Report Card Page -->
    <div class="report-page">
        <!-- School Crest & Header -->
        <div class="school-header">
            <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #5d7936; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <i class="fa-solid fa-school"></i>
                </div>
                <div>
                    <h1 class="school-name">ELMWOOD INTERNATIONAL SCHOOL</h1>
                </div>
            </div>
            <div class="school-motto">"Excellence in Education, Integrity in Character"</div>
            <div class="school-contacts">
                Plot 12, Education Ridge, Kampala &bull; Tel: +256 700 123 456 &bull; Email: info@elmwoodschool.ac &bull; www.elmwoodschool.ac
            </div>
        </div>

        <!-- Banner Title -->
        <div class="report-title-banner">
            Official Term Academic & Character Progress Report
        </div>

        <!-- Student Meta Information -->
        <table class="meta-table">
            <tr>
                <td class="meta-label">Student Name:</td>
                <td class="meta-val"><strong><?= View::e($reportCard['first_name'] . ' ' . ($reportCard['middle_name'] ? $reportCard['middle_name'] . ' ' : '') . $reportCard['last_name']) ?></strong></td>
                <td class="meta-label">Student ID:</td>
                <td class="meta-val"><strong><?= View::e($reportCard['student_code']) ?></strong></td>
            </tr>
            <tr>
                <td class="meta-label">Class & Section:</td>
                <td class="meta-val"><?= View::e($reportCard['class_name']) ?> (<?= View::e($reportCard['class_nickname'] ?: 'Class') ?>)</td>
                <td class="meta-label">Department:</td>
                <td class="meta-val"><?= View::e($reportCard['department_name']) ?></td>
            </tr>
            <tr>
                <td class="meta-label">Academic Year:</td>
                <td class="meta-val"><?= View::e($reportCard['year_name']) ?></td>
                <td class="meta-label">Term:</td>
                <td class="meta-val"><?= View::e($reportCard['term_name']) ?></td>
            </tr>
            <tr>
                <td class="meta-label">Gender:</td>
                <td class="meta-val"><?= View::e($reportCard['gender']) ?></td>
                <td class="meta-label">Date of Birth:</td>
                <td class="meta-val"><?= !empty($reportCard['date_of_birth']) ? date('d M Y', strtotime($reportCard['date_of_birth'])) : '-' ?></td>
            </tr>
        </table>

        <!-- Term Attendance Record Strip -->
        <div class="attendance-strip">
            <div>
                <div class="att-item-num"><?= $attTotal ?></div>
                <div class="att-item-label">Total Days</div>
            </div>
            <div>
                <div class="att-item-num" style="color: #166534;"><?= $attPresent ?></div>
                <div class="att-item-label">Days Present</div>
            </div>
            <div>
                <div class="att-item-num" style="color: #991b1b;"><?= max(0, $attTotal - $attPresent) ?></div>
                <div class="att-item-label">Days Absent</div>
            </div>
            <div>
                <div class="att-item-num"><?= $attRate ?>%</div>
                <div class="att-item-label">Attendance Rate</div>
            </div>
        </div>

        <!-- Academic Subjects Performance Table -->
        <table class="results-table">
            <thead>
                <tr>
                    <th style="width: 32%;">Subject</th>
                    <th style="width: 14%; text-align: center;">Coursework (40%)</th>
                    <th style="width: 14%; text-align: center;">Exam (60%)</th>
                    <th style="width: 14%; text-align: center;">Total %</th>
                    <th style="width: 10%; text-align: center;">Grade</th>
                    <th style="width: 16%;">Evaluation</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($subjects)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No subject grades recorded for this term.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($subjects as $sb): ?>
                        <?php
                            $grade = $sb['grade'];
                            $pillClass = in_array($grade, ['A*', 'A']) ? 'grade-a' : (in_array($grade, ['B', 'C']) ? 'grade-b' : (in_array($grade, ['D', 'E']) ? 'grade-c' : 'grade-d'));
                        ?>
                        <tr>
                            <td><strong><?= View::e($sb['subject_name']) ?></strong></td>
                            <td style="text-align: center;"><?= (float)$sb['assessment_marks'] ?>%</td>
                            <td style="text-align: center;"><?= (float)$sb['exam_marks'] ?>%</td>
                            <td style="text-align: center;"><strong><?= (float)$sb['total_marks'] ?>%</strong></td>
                            <td style="text-align: center;">
                                <span class="grade-pill <?= $pillClass ?>"><?= View::e($grade) ?></span>
                            </td>
                            <td><small><?= View::e($sb['teacher_remarks'] ?: 'Satisfactory') ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Grading Legend -->
        <div class="d-flex flex-wrap align-items-center justify-content-between p-2 rounded mb-3" style="background: #fafaea; border: 1px solid #e5e7eb; font-size: 0.72rem;">
            <span class="fw-bold text-muted text-uppercase">Grading Key:</span>
            <?php foreach ($gradingScales as $gs): ?>
                <span><strong><?= View::e($gs['grade']) ?>:</strong> <?= (int)$gs['min_score'] ?>-<?= (int)$gs['max_score'] ?>% (<?= View::e($gs['description']) ?>)</span>
            <?php endforeach; ?>
        </div>

        <!-- Class Teacher Remarks -->
        <div class="comments-section">
            <div class="comments-title">
                <i class="fa-solid fa-comment-dots me-1"></i> Class Teacher's Detailed Comments & Recommendations:
            </div>
            <div class="comments-body">
                <?= !empty($reportCard['teacher_comments']) ? nl2br(View::e($reportCard['teacher_comments'])) : '<em>Consistent progress and good classroom participation demonstrated throughout the term.</em>' ?>
            </div>
        </div>

        <!-- Head Teacher Remarks -->
        <div class="comments-section">
            <div class="comments-title">
                <i class="fa-solid fa-stamp me-1"></i> Head Teacher's General Remarks & Endorsement:
            </div>
            <div class="comments-body">
                <?= !empty($reportCard['head_teacher_comments']) ? nl2br(View::e($reportCard['head_teacher_comments'])) : '<em>A commendable term of academic achievement and character growth. Encouraged to keep up the standard.</em>' ?>
            </div>
        </div>

        <!-- Official Signatures Strip -->
        <div class="signatures-row">
            <div class="sig-block">
                <strong>Class Teacher</strong><br>
                <span>Elmwood International School</span>
            </div>
            <div class="sig-block">
                <strong>Head Teacher / School Administrator</strong><br>
                <span>Official Seal & Signature</span>
            </div>
        </div>
    </div>

</body>
</html>
