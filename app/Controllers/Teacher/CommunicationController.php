<?php
/**
 * Teacher Communication Controller
 * Announcements and broadcast inbox for teachers
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Teacher;

use App\Helpers\Auth;
use App\Helpers\Router;
use App\Helpers\View;
use App\Models\Message;
use App\Models\WebsiteAnnouncement;
use App\Models\Teacher;

class CommunicationController
{
    /**
     * Teacher Announcements & Staff Messages Feed
     */
    public function announcements(): void
    {
        $user = Auth::user();
        $teacher = Teacher::findByUserId((int)$user['id']);

        // 1. School announcements
        $schoolAnnouncements = WebsiteAnnouncement::all(true);

        // 2. Direct broadcast messages received by this teacher user
        $messages = Message::forUser((int)$user['id'], 30);

        View::render('teacher.communication.index', [
            'title'               => 'Staff Announcements & Messages | Teacher Portal',
            'user'                => $user,
            'teacher'             => $teacher,
            'schoolAnnouncements' => $schoolAnnouncements,
            'messages'            => $messages,
        ], 'teacher');
    }

    /**
     * Mark message as read
     */
    public function markRead(string $id): void
    {
        $user = Auth::user();
        Message::markAsRead((int)$id, (int)$user['id']);
        Router::redirect(View::url('/teacher/announcements'));
    }
}
