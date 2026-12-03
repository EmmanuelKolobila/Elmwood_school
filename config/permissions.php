<?php
/**
 * Role and Permission Mapping Configuration
 * Elmwood International School
 */

return [
    'roles' => [
        'super_admin'         => 'Super Administrator / School Administrator',
        'principal'           => 'Principal',
        'primary_coordinator' => 'Primary Coordinator',
        'eyfs_head'           => 'Head of Early Years Foundation (EYFS)',
        'lead_teacher'        => 'Lead Teacher',
        'teaching_assistant'  => 'Teaching / Learning Support Assistant',
        'head_teacher'        => 'Head Teacher',
        'class_teacher'       => 'Class Teacher',
        'subject_teacher'     => 'Subject Teacher',
        'receptionist'        => 'Receptionist',
        'security'            => 'Security Officer',
        'support_staff'       => 'Support Staff',
        'parent'              => 'Parent / Guardian',
        'student'             => 'Student',
    ],

    'role_hierarchy' => [
        'super_admin'         => 100,
        'principal'           => 90,
        'head_teacher'        => 80,
        'primary_coordinator' => 75,
        'eyfs_head'           => 75,
        'lead_teacher'        => 55,
        'class_teacher'       => 50,
        'subject_teacher'     => 40,
        'teaching_assistant'  => 35,
        'receptionist'        => 30,
        'security'            => 20,
        'support_staff'       => 10,
        'parent'              => 5,
        'student'             => 1,
    ],

    'default_redirects' => [
        'super_admin'         => '/admin/dashboard',
        'principal'           => '/teacher/dashboard',
        'primary_coordinator' => '/teacher/dashboard',
        'eyfs_head'           => '/teacher/dashboard',
        'lead_teacher'        => '/teacher/dashboard',
        'teaching_assistant'  => '/teacher/dashboard',
        'head_teacher'        => '/admin/dashboard',
        'class_teacher'       => '/teacher/dashboard',
        'subject_teacher'     => '/teacher/dashboard',
        'receptionist'        => '/reception/dashboard',
        'security'            => '/security/dashboard',
        'support_staff'       => '/staff/dashboard',
        'parent'              => '/parent/dashboard',
        'student'             => '/student/dashboard',
    ],
];
