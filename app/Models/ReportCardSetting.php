<?php
/**
 * Report Card Template Settings Model
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class ReportCardSetting
{
    public static function get(): array
    {
        $row = Database::fetchOne("SELECT * FROM report_card_settings WHERE id = 1 LIMIT 1");
        if ($row) {
            return $row;
        }

        return [
            'id'                          => 1,
            'school_name'                 => 'Elmwood International School',
            'school_motto'                => 'Nurturing Inquiring Minds, Inspiring Global Citizens',
            'school_address'              => 'Accra, Ghana',
            'school_phone'                => '+233 30 000 0000',
            'school_email'                => 'academics@elmwoodschool.ac',
            'logo_path'                   => '/images/logo_polished.png',
            'report_title'                => 'OFFICIAL TERM ACADEMIC REPORT CARD',
            'footer_note'                 => 'This report card is an official academic record of Elmwood International School.',
            'show_student_photo'          => 1,
            'show_dob'                    => 1,
            'show_class_position'         => 0,
            'rank_incomplete_students'    => 0,
            'show_attendance'             => 1,
            'show_conduct_attitude'       => 1,
            'show_strengths_improvements' => 1,
            'show_participation'          => 1,
            'show_recommendations'        => 1,
            'show_teacher_comments'       => 1,
            'show_headteacher_comments'   => 1,
            'show_promotion_status'       => 1,
            'teacher_signature_label'     => 'Class / Lead Teacher Signature',
            'headteacher_signature_label' => 'Headteacher / Principal Signature',
            'headteacher_name'            => 'Dr. Eleanor Vance',
        ];
    }

    public static function update(array $data, int $userId): bool
    {
        $old = self::get();
        Database::query("
            UPDATE report_card_settings
            SET school_name = ?,
                school_motto = ?,
                school_address = ?,
                school_phone = ?,
                school_email = ?,
                logo_path = ?,
                report_title = ?,
                footer_note = ?,
                show_student_photo = ?,
                show_dob = ?,
                show_class_position = ?,
                rank_incomplete_students = ?,
                show_attendance = ?,
                show_conduct_attitude = ?,
                show_strengths_improvements = ?,
                show_participation = ?,
                show_recommendations = ?,
                show_teacher_comments = ?,
                show_headteacher_comments = ?,
                show_promotion_status = ?,
                teacher_signature_label = ?,
                headteacher_signature_label = ?,
                headteacher_name = ?,
                updated_by_user_id = ?,
                updated_at = NOW()
            WHERE id = 1
        ", [
            trim((string)($data['school_name'] ?? $old['school_name'])),
            trim((string)($data['school_motto'] ?? $old['school_motto'])),
            trim((string)($data['school_address'] ?? $old['school_address'])),
            trim((string)($data['school_phone'] ?? $old['school_phone'])),
            trim((string)($data['school_email'] ?? $old['school_email'])),
            !empty($data['logo_path']) ? trim((string)$data['logo_path']) : $old['logo_path'],
            trim((string)($data['report_title'] ?? $old['report_title'])),
            trim((string)($data['footer_note'] ?? $old['footer_note'])),
            !empty($data['show_student_photo']) ? 1 : 0,
            !empty($data['show_dob']) ? 1 : 0,
            !empty($data['show_class_position']) ? 1 : 0,
            !empty($data['rank_incomplete_students']) ? 1 : 0,
            !empty($data['show_attendance']) ? 1 : 0,
            !empty($data['show_conduct_attitude']) ? 1 : 0,
            !empty($data['show_strengths_improvements']) ? 1 : 0,
            !empty($data['show_participation']) ? 1 : 0,
            !empty($data['show_recommendations']) ? 1 : 0,
            !empty($data['show_teacher_comments']) ? 1 : 0,
            !empty($data['show_headteacher_comments']) ? 1 : 0,
            !empty($data['show_promotion_status']) ? 1 : 0,
            trim((string)($data['teacher_signature_label'] ?? $old['teacher_signature_label'])),
            trim((string)($data['headteacher_signature_label'] ?? $old['headteacher_signature_label'])),
            trim((string)($data['headteacher_name'] ?? $old['headteacher_name'])),
            $userId,
        ]);

        AcademicAuditLog::record('report_card_settings_updated', 'report_card_settings', '1', [
            'previous_value' => $old,
            'new_value'      => $data,
        ]);

        return true;
    }
}
