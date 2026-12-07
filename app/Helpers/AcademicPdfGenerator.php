<?php
/**
 * Pure-PHP A4 Report Card PDF 1.4 Generator
 * Generates downloadable single-student and combined multi-student A4 PDF files without external packages
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

class AcademicPdfGenerator
{
    /**
     * Stream an A4 PDF containing one or multiple report cards
     */
    public static function streamReportCardsPdf(array $reportCards, string $filename = 'Elmwood_Report_Card.pdf'): void
    {
        $pdfBinary = self::buildReportCardsPdfBinary($reportCards);

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdfBinary));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $pdfBinary;
        exit;
    }

    /**
     * Build PDF binary string (A4 = 595.28 x 841.89 pt)
     */
    public static function buildReportCardsPdfBinary(array $reportCards): string
    {
        $pageStreams = [];
        foreach ($reportCards as $rc) {
            $pageStreams[] = self::renderReportCardPageStream($rc);
        }

        if (empty($pageStreams)) {
            $pageStreams[] = "BT /F1 12 Tf 50 750 Td (No report card records available.) Tj ET\n";
        }

        // PDF Object Builder
        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

        $pageObjectIds = [];
        $nextObjId = 5; // 1=Catalog, 2=Pages, 3=FontRegular, 4=FontBold
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";

        foreach ($pageStreams as $stream) {
            $pageObjId = $nextObjId++;
            $contentObjId = $nextObjId++;
            $pageObjectIds[] = $pageObjId;

            $compressed = function_exists('gzcompress') ? gzcompress($stream) : false;
            if ($compressed !== false) {
                $objects[$contentObjId] = "<< /Length " . strlen($compressed) . " /Filter /FlateDecode >>\nstream\n" . $compressed . "\nendstream";
            } else {
                $objects[$contentObjId] = "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
            }

            $objects[$pageObjId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595.28 841.89] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentObjId} 0 R >>";
        }

        $kidsStr = implode(' ', array_map(fn($id) => "{$id} 0 R", $pageObjectIds));
        $objects[2] = "<< /Type /Pages /Kids [ {$kidsStr} ] /Count " . count($pageObjectIds) . " >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $maxId = count($objects);
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }

    private static function esc(string $text): string
    {
        $clean = iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text);
        if ($clean === false) {
            $clean = preg_replace('/[^\x20-\x7E]/', '', $text);
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], (string)$clean);
    }

    private static function drawText(float $x, float $y, string $text, string $font = 'F1', float $size = 10, string $rgb = '0.12 0.15 0.08'): string
    {
        return sprintf("BT /%s %.1f Tf %s rg %.2f %.2f Td (%s) Tj ET\n", $font, $size, $rgb, $x, $y, self::esc($text));
    }

    private static function drawRect(float $x, float $y, float $w, float $h, ?string $fillRgb = null, ?string $strokeRgb = null, float $lw = 0.6): string
    {
        $s = sprintf("%.2f w\n", $lw);
        if ($fillRgb && $strokeRgb) {
            $s .= sprintf("%s rg %s RG %.2f %.2f %.2f %.2f re B\n", $fillRgb, $strokeRgb, $x, $y, $w, $h);
        } elseif ($fillRgb) {
            $s .= sprintf("%s rg %.2f %.2f %.2f %.2f re f\n", $fillRgb, $x, $y, $w, $h);
        } elseif ($strokeRgb) {
            $s .= sprintf("%s RG %.2f %.2f %.2f %.2f re S\n", $strokeRgb, $x, $y, $w, $h);
        }
        return $s;
    }

    private static function wrapLines(string $text, int $maxChars = 88): array
    {
        $wrapped = wordwrap(trim($text), $maxChars, "\n", true);
        return explode("\n", $wrapped);
    }

    /**
     * Render single A4 page stream
     */
    private static function renderReportCardPageStream(array $rc): string
    {
        $tpl = $rc['template'] ?? [];
        $green = '0.365 0.475 0.212';     // #5d7936
        $cream = '0.980 0.980 0.918';     // #fafaea
        $blue  = '0.639 0.851 0.976';     // #a3d9f9
        $border = '0.820 0.840 0.780';
        $dark  = '0.118 0.149 0.078';
        $muted = '0.380 0.420 0.340';

        $s = "";
        // Outer double border
        $s .= self::drawRect(24, 24, 547.28, 793.89, null, $green, 1.5);
        $s .= self::drawRect(28, 28, 539.28, 785.89, null, $blue, 0.7);

        // Header banner
        $schoolName = strtoupper((string)($tpl['school_name'] ?? 'ELMWOOD INTERNATIONAL SCHOOL'));
        $motto = (string)($tpl['school_motto'] ?? 'Nurturing Inquiring Minds, Inspiring Global Citizens');
        $addr = trim(($tpl['school_address'] ?? 'Accra, Ghana') . ' | ' . ($tpl['school_phone'] ?? '') . ' | ' . ($tpl['school_email'] ?? ''));

        $s .= self::drawText(42, 785, $schoolName, 'F2', 16, $green);
        $s .= self::drawText(42, 770, '"' . $motto . '"', 'F1', 8.5, $muted);
        $s .= self::drawText(42, 757, $addr, 'F1', 8, $muted);

        // Title bar
        $reportTitle = strtoupper((string)($tpl['report_title'] ?? 'OFFICIAL TERM ACADEMIC REPORT CARD'));
        $s .= self::drawRect(40, 728, 515, 22, $green);
        $s .= self::drawText(50, 735, $reportTitle . ' - ' . ($rc['year_name'] ?? '') . ' (' . ($rc['term_name'] ?? '') . ')', 'F2', 10, '1 1 1');

        // Student Info Box
        $s .= self::drawRect(40, 662, 515, 60, $cream, $border, 0.7);
        $fullName = trim(($rc['first_name'] ?? '') . ' ' . (($rc['middle_name'] ?? '') ? $rc['middle_name'] . ' ' : '') . ($rc['last_name'] ?? ''));
        $s .= self::drawText(50, 706, 'Student Name:', 'F2', 8.5, $green);
        $s .= self::drawText(125, 706, $fullName, 'F2', 9, $dark);
        $s .= self::drawText(320, 706, 'Student ID:', 'F2', 8.5, $green);
        $s .= self::drawText(395, 706, (string)($rc['student_code'] ?? ''), 'F1', 9, $dark);

        $classLabel = ($rc['class_name'] ?? '') . (!empty($rc['class_nickname']) ? ' (' . $rc['class_nickname'] . ')' : '');
        $s .= self::drawText(50, 690, 'Class / Level:', 'F2', 8.5, $green);
        $s .= self::drawText(125, 690, $classLabel, 'F1', 9, $dark);
        $s .= self::drawText(320, 690, 'Class Teacher:', 'F2', 8.5, $green);
        $s .= self::drawText(395, 690, (string)($rc['class_teacher_name'] ?? 'Assigned Teacher'), 'F1', 9, $dark);

        $s .= self::drawText(50, 674, 'Department:', 'F2', 8.5, $green);
        $s .= self::drawText(125, 674, (string)($rc['department_name'] ?? ''), 'F1', 9, $dark);
        if (!empty($tpl['show_dob']) && !empty($rc['date_of_birth'])) {
            $s .= self::drawText(320, 674, 'Date of Birth:', 'F2', 8.5, $green);
            $s .= self::drawText(395, 674, date('d M Y', strtotime($rc['date_of_birth'])), 'F1', 9, $dark);
        }

        // General Performance & Attendance Strip
        $y = 626;
        $s .= self::drawRect(40, $y, 515, 28, '1 1 1', $green, 0.8);
        $avg = number_format((float)($rc['average_score'] ?? 0), 2) . '%';
        $tot = number_format((float)($rc['total_score'] ?? 0), 1);
        $cnt = (int)($rc['subjects_count'] ?? count($rc['subjects'] ?? []));
        $oGrade = (string)($rc['overall_grade'] ?? '-');
        $attTxt = ((int)($rc['attendance_total'] ?? 0) > 0)
            ? ($rc['attendance_present'] . '/' . $rc['attendance_total'] . ' (' . round(((int)$rc['attendance_present'] / (int)$rc['attendance_total']) * 100, 1) . '%)')
            : 'Unavailable';

        $s .= self::drawText(48, $y + 16, 'TOTAL: ' . $tot, 'F2', 8, $dark);
        $s .= self::drawText(130, $y + 16, 'AVERAGE: ' . $avg, 'F2', 8, $green);
        $s .= self::drawText(230, $y + 16, 'SUBJECTS: ' . $cnt, 'F2', 8, $dark);
        $s .= self::drawText(310, $y + 16, 'GRADE: ' . $oGrade, 'F2', 8, $green);
        if (!empty($tpl['show_class_position']) && !empty($rc['class_position'])) {
            $s .= self::drawText(380, $y + 16, 'POS: ' . $rc['class_position'] . '/' . ($rc['class_total_students'] ?? ''), 'F2', 8, $dark);
        }
        if (!empty($tpl['show_attendance'])) {
            $s .= self::drawText(48, $y + 5, 'Attendance: ' . $attTxt, 'F1', 8, $muted);
        }
        if (!empty($tpl['show_conduct_attitude'])) {
            $s .= self::drawText(230, $y + 5, 'Conduct: ' . ($rc['conduct'] ?: 'Good') . '  |  Attitude: ' . ($rc['attitude'] ?: 'Positive'), 'F1', 8, $muted);
        }

        // Dynamic Academic Performance Table
        $subjects = $rc['subjects'] ?? [];
        $compHeaders = [];
        foreach ($subjects as $sb) {
            if (!empty($sb['components'])) {
                foreach ($sb['components'] as $cp) {
                    $compHeaders[$cp['component_name']] = (float)$cp['weight_percentage'];
                }
                break;
            }
        }

        $y = 598;
        $s .= self::drawRect(40, $y, 515, 20, $green);
        $s .= self::drawText(46, $y + 6, 'Subject', 'F2', 8, '1 1 1');

        $compNames = array_keys($compHeaders);
        $compCount = count($compNames);
        $compStartX = 175.0;
        $compZoneWidth = $compCount > 0 ? 195.0 : 0.0;
        $compColW = $compCount > 0 ? ($compZoneWidth / $compCount) : 0.0;

        foreach ($compNames as $idx => $cName) {
            $short = strlen($cName) > 8 ? substr($cName, 0, 7) . '.' : $cName;
            $wLabel = $short . '(' . (int)$compHeaders[$cName] . ')';
            $s .= self::drawText($compStartX + ($idx * $compColW), $y + 6, $wLabel, 'F2', 6.8, '1 1 1');
        }
        if ($compCount === 0) {
            $s .= self::drawText(205, $y + 6, 'Assess.', 'F2', 8, '1 1 1');
            $s .= self::drawText(265, $y + 6, 'Exam', 'F2', 8, '1 1 1');
        }

        $s .= self::drawText(378, $y + 6, 'Total', 'F2', 8, '1 1 1');
        $s .= self::drawText(418, $y + 6, 'Grade', 'F2', 8, '1 1 1');
        $s .= self::drawText(455, $y + 6, 'Remark', 'F2', 8, '1 1 1');

        $rowY = $y - 18;
        foreach (array_slice($subjects, 0, 14) as $i => $sb) {
            $fill = ($i % 2 === 1) ? $cream : '1 1 1';
            $s .= self::drawRect(40, $rowY, 515, 18, $fill, $border, 0.4);
            $sName = strlen($sb['subject_name']) > 23 ? substr($sb['subject_name'], 0, 21) . '..' : $sb['subject_name'];
            $s .= self::drawText(46, $rowY + 5, $sName, 'F1', 8, $dark);

            if ($compCount > 0) {
                $map = [];
                foreach ($sb['components'] ?? [] as $cp) {
                    $map[$cp['component_name']] = $cp['weighted_score'];
                }
                foreach ($compNames as $idx => $cName) {
                    $val = isset($map[$cName]) ? number_format((float)$map[$cName], 1) : '-';
                    $s .= self::drawText($compStartX + ($idx * $compColW) + 4, $rowY + 5, $val, 'F1', 7.5, $dark);
                }
            } else {
                $s .= self::drawText(208, $rowY + 5, number_format((float)($sb['assessment_marks'] ?? 0), 1), 'F1', 8, $dark);
                $s .= self::drawText(266, $rowY + 5, number_format((float)($sb['exam_marks'] ?? 0), 1), 'F1', 8, $dark);
            }

            $s .= self::drawText(378, $rowY + 5, number_format((float)$sb['total_marks'], 1) . '%', 'F2', 8, $dark);
            $s .= self::drawText(422, $rowY + 5, (string)$sb['grade'], 'F2', 8, $green);
            $rem = (string)($sb['teacher_remarks'] ?: '');
            $remShort = strlen($rem) > 20 ? substr($rem, 0, 18) . '..' : $rem;
            $s .= self::drawText(455, $rowY + 5, $remShort, 'F1', 7.2, $muted);

            $rowY -= 18;
        }

        // Comments Section
        $cy = min($rowY - 12, 310);
        if (!empty($tpl['show_teacher_comments']) || !empty($tpl['show_headteacher_comments'])) {
            $s .= self::drawRect(40, $cy - 95, 515, 105, $cream, $border, 0.7);
            $ty = $cy - 4;
            if (!empty($tpl['show_teacher_comments'])) {
                $s .= self::drawText(48, $ty, 'Class / Lead Teacher Comments:', 'F2', 8.5, $green);
                $ty -= 12;
                $tComm = $rc['teacher_comments'] ?: 'Good consistent effort shown throughout the academic term.';
                foreach (array_slice(self::wrapLines($tComm, 92), 0, 2) as $line) {
                    $s .= self::drawText(48, $ty, $line, 'F1', 8, $dark);
                    $ty -= 11;
                }
            }
            if (!empty($tpl['show_strengths_improvements']) && !empty($rc['strengths'])) {
                $s .= self::drawText(48, $ty, 'Strengths: ' . substr((string)$rc['strengths'], 0, 82), 'F1', 7.8, $muted);
                $ty -= 11;
            }
            if (!empty($tpl['show_recommendations']) && !empty($rc['recommendations'])) {
                $s .= self::drawText(48, $ty, 'Recommendations: ' . substr((string)$rc['recommendations'], 0, 78), 'F1', 7.8, $muted);
                $ty -= 11;
            }
            if (!empty($tpl['show_headteacher_comments'])) {
                $s .= self::drawText(48, $ty - 2, 'Headteacher / Principal Comments:', 'F2', 8.5, $green);
                $hComm = $rc['head_teacher_comments'] ?: 'Approved. Keep striving for excellence.';
                $s .= self::drawText(48, $ty - 13, substr($hComm, 0, 92), 'F1', 8, $dark);
            }
            if (!empty($tpl['show_promotion_status']) && !empty($rc['promotion_status'])) {
                $s .= self::drawText(48, $cy - 88, 'Status / Progression: ' . $rc['promotion_status'], 'F2', 8, $green);
            }
        }

        // Signatures & Stamp Footer
        $sy = 65;
        $s .= self::drawRect(45, $sy + 20, 145, 0.6, null, $muted, 0.6);
        $s .= self::drawText(45, $sy + 8, (string)($tpl['teacher_signature_label'] ?? 'Class / Lead Teacher'), 'F2', 7.5, $dark);
        $s .= self::drawText(45, $sy - 2, (string)($rc['class_teacher_name'] ?? ''), 'F1', 7.5, $muted);

        $s .= self::drawRect(225, $sy + 20, 145, 0.6, null, $muted, 0.6);
        $s .= self::drawText(225, $sy + 8, (string)($tpl['headteacher_signature_label'] ?? 'Headteacher / Principal'), 'F2', 7.5, $dark);
        $s .= self::drawText(225, $sy - 2, (string)($tpl['headteacher_name'] ?? 'Headteacher'), 'F1', 7.5, $muted);

        // Stamp & Date box
        $s .= self::drawRect(410, $sy - 5, 140, 42, null, $green, 0.8);
        $s .= self::drawText(425, $sy + 22, 'OFFICIAL SCHOOL STAMP', 'F2', 7.5, $green);
        $issued = !empty($rc['issued_date']) ? date('d M Y', strtotime($rc['issued_date'])) : date('d M Y');
        $s .= self::drawText(425, $sy + 6, 'Date Issued: ' . $issued, 'F1', 7.5, $dark);

        $s .= self::drawText(40, 36, substr((string)($tpl['footer_note'] ?? 'Official Elmwood International School Academic Record'), 0, 105), 'F1', 7, $muted);

        return $s;
    }
}
