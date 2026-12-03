<?php
/**
 * Public Website Controller
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Database;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use Throwable;

class HomeController
{
    /**
     * Homepage
     */
    public function index(): void
    {
        $departments = [];
        $announcements = [];
        $activities = [];
        $events = [];

        try {
            $db = Database::getConnection();

            // Fetch departments with class counts
            $departments = Database::fetchAll("
                SELECT d.*, COUNT(c.id) as class_count
                FROM departments d
                LEFT JOIN classes c ON c.department_id = d.id AND c.is_active = 1
                WHERE d.is_active = 1
                GROUP BY d.id
                ORDER BY d.sort_order ASC
            ");

            // Fetch active announcements
            $announcements = Database::fetchAll("
                SELECT * FROM website_announcements 
                WHERE is_active = 1 
                ORDER BY display_order ASC, created_at DESC 
                LIMIT 3
            ");

            // Fetch published activities
            $activities = Database::fetchAll("
                SELECT * FROM school_activities 
                WHERE is_published = 1 
                ORDER BY activity_date DESC 
                LIMIT 3
            ");

            // Fetch upcoming events
            $events = Database::fetchAll("
                SELECT * FROM school_events 
                WHERE is_published = 1 AND event_date >= CURDATE()
                ORDER BY event_date ASC, start_time ASC 
                LIMIT 3
            ");

            if (empty($events)) {
                // Fetch recent events if no future events yet
                $events = Database::fetchAll("
                    SELECT * FROM school_events 
                    WHERE is_published = 1 
                    ORDER BY event_date DESC 
                    LIMIT 3
                ");
            }
        } catch (Throwable $e) {
            // Graceful fallback if database is being initialized
        }

        View::render('website.index', [
            'title'         => 'Elmwood International School | Nurturing Inquiring Minds',
            'departments'   => $departments,
            'announcements' => $announcements,
            'activities'    => $activities,
            'events'        => $events,
            'page'          => Database::fetch("SELECT * FROM website_pages WHERE page_key = 'home' LIMIT 1"),
        ], 'website');
    }

    /**
     * About Us Page
     */
    public function about(): void
    {
        $page = Database::fetch("SELECT * FROM website_pages WHERE page_key = 'about' LIMIT 1");
        View::render('website.about', [
            'title' => 'About Us | Elmwood International School',
            'page'  => $page,
        ], 'website');
    }

    /**
     * Academics Page
     */
    public function academics(): void
    {
        $classesByDept = [];
        try {
            $classes = Database::fetchAll("
                SELECT c.*, d.name as dept_name, d.code as dept_code, ks.name as key_stage_name
                FROM classes c
                JOIN departments d ON d.id = c.department_id
                LEFT JOIN key_stages ks ON ks.id = c.key_stage_id
                WHERE c.is_active = 1
                ORDER BY d.sort_order ASC, c.sort_order ASC
            ");

            foreach ($classes as $c) {
                $classesByDept[$c['dept_name']][] = $c;
            }
        } catch (Throwable $e) {}

        $page = Database::fetch("SELECT * FROM website_pages WHERE page_key = 'academics' LIMIT 1");

        View::render('website.academics', [
            'title'         => 'Academic Programmes & School Structure | Elmwood School',
            'classesByDept' => $classesByDept,
            'page'          => $page,
        ], 'website');
    }

    /**
     * Admissions Page
     */
    public function admissions(): void
    {
        $page = Database::fetch("SELECT * FROM website_pages WHERE page_key = 'admissions' LIMIT 1");
        View::render('website.admissions', [
            'title' => 'Admissions & Enrolment | Elmwood International School',
            'page'  => $page,
        ], 'website');
    }

    /**
     * School Activities & Gallery Page
     */
    public function gallery(): void
    {
        $activities = [];
        try {
            $category = $_GET['category'] ?? null;
            if ($category) {
                $activities = Database::fetchAll("
                    SELECT * FROM school_activities 
                    WHERE is_published = 1 AND category = ?
                    ORDER BY activity_date DESC
                ", [$category]);
            } else {
                $activities = Database::fetchAll("
                    SELECT * FROM school_activities 
                    WHERE is_published = 1 
                    ORDER BY activity_date DESC
                ");
            }
        } catch (Throwable $e) {}

        View::render('website.gallery', [
            'title' => 'School Activities & Campus Gallery | Elmwood School',
            'activities' => $activities,
            'activeCategory' => $_GET['category'] ?? 'all',
        ], 'website');
    }

    /**
     * News and Announcements Page
     */
    public function news(): void
    {
        $announcements = [];
        try {
            $announcements = Database::fetchAll("
                SELECT * FROM website_announcements 
                WHERE is_active = 1 
                ORDER BY display_order ASC, created_at DESC
            ");
        } catch (Throwable $e) {}

        View::render('website.news', [
            'title' => 'News & Announcements | Elmwood International School',
            'announcements' => $announcements,
        ], 'website');
    }

    /**
     * Events & School Calendar Page
     */
    public function events(): void
    {
        $events = [];
        try {
            $events = Database::fetchAll("
                SELECT * FROM school_events 
                WHERE is_published = 1 
                ORDER BY event_date ASC, start_time ASC
            ");
        } catch (Throwable $e) {}

        View::render('website.events', [
            'title' => 'School Calendar & Events | Elmwood International School',
            'events' => $events,
        ], 'website');
    }

    /**
     * Contact Us Page
     */
    public function contact(): void
    {
        $campus = null;
        try {
            $campus = Database::fetchOne("SELECT * FROM campus_settings WHERE is_active = 1 LIMIT 1");
        } catch (Throwable $e) {}

        View::render('website.contact', [
            'title' => 'Contact Us | Elmwood International School',
            'campus' => $campus,
        ], 'website');
    }

    /**
     * Handle Contact Form Submission
     */
    public function submitContact(): void
    {
        $validator = Validator::make($_POST, [
            'full_name' => 'required|min:3|max:100',
            'email'     => 'required|email|max:120',
            'phone'     => 'required|min:7|max:30',
            'subject'   => 'required|min:3|max:150',
            'message'   => 'required|min:10',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            header('Location: ' . View::url('/contact'));
            exit;
        }

        // Record notification in database for super_admin
        try {
            $db = Database::getConnection();
            $adminUser = Database::fetchOne("
                SELECT u.id 
                FROM users u 
                JOIN user_roles ur ON ur.user_id = u.id 
                WHERE ur.role_id = 1 
                LIMIT 1
            ");

            if ($adminUser) {
                $notif = $db->prepare("
                    INSERT INTO notifications (user_id, title, message, type, icon, created_at)
                    VALUES (?, ?, ?, 'info', 'fa-envelope', NOW())
                ");
                $title = "New Website Inquiry: " . substr(trim($_POST['subject']), 0, 80);
                $body = "From: " . trim($_POST['full_name']) . " (" . trim($_POST['email']) . " / " . trim($_POST['phone']) . ")\n\n" . trim($_POST['message']);
                $notif->execute([$adminUser['id'], $title, $body]);
            }

            Session::setFlash('success', 'Thank you for reaching out to Elmwood International School! Our admissions desk will respond shortly.');
        } catch (Throwable $e) {
            Session::setFlash('success', 'Thank you! Your message has been received.');
        }

        header('Location: ' . View::url('/contact'));
        exit;
    }
}
