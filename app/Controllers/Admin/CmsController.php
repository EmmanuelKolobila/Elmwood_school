<?php
/**
 * Admin CMS Controller
 * Manage public website pages, school activities, gallery, and calendar events
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\WebsitePage;
use App\Models\SchoolEvent;
use App\Models\SchoolActivity;

class CmsController
{
    /**
     * Website Pages Content Editor
     */
    public function pages(): void
    {
        $pages = WebsitePage::all();

        View::render('admin.cms.pages', [
            'title' => 'Website Content Management (CMS) | Elmwood Admin',
            'pages' => $pages,
        ], 'admin');
    }

    /**
     * Update Website Page Content
     */
    public function updatePage(string $key): void
    {
        $user = Auth::user();

        $validator = Validator::make($_POST, [
            'title'   => 'required|min:3',
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/cms/pages'));
            return;
        }

        WebsitePage::updatePage($key, [
            'title'            => $_POST['title'],
            'subtitle'         => $_POST['subtitle'] ?? '',
            'content'          => $_POST['content'],
            'meta_description' => $_POST['meta_description'] ?? '',
        ], (int)$user['id']);

        Session::setFlash('success', "Page '{$key}' content updated successfully.");
        Router::redirect(View::url('/admin/cms/pages'));
    }

    /**
     * School Calendar Events Management
     */
    public function events(): void
    {
        $events = SchoolEvent::all();

        View::render('admin.cms.events', [
            'title'  => 'School Calendar Events | Elmwood Admin',
            'events' => $events,
        ], 'admin');
    }

    /**
     * Store Event
     */
    public function storeEvent(): void
    {
        $user = Auth::user();

        $validator = Validator::make($_POST, [
            'title'       => 'required|min:3',
            'event_date'  => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/cms/events'));
            return;
        }

        SchoolEvent::create([
            'title'        => $_POST['title'],
            'description'  => $_POST['description'],
            'event_date'   => $_POST['event_date'],
            'start_time'   => $_POST['start_time'] ?? '08:30:00',
            'end_time'     => $_POST['end_time'] ?? '15:30:00',
            'location'     => $_POST['location'] ?? 'Main Campus Assembly Hall',
            'audience'     => $_POST['audience'] ?? 'All',
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'created_by'   => (int)$user['id'],
        ]);

        Session::setFlash('success', 'School event published.');
        Router::redirect(View::url('/admin/cms/events'));
    }

    /**
     * Update Event
     */
    public function updateEvent(string $id): void
    {
        $eventId = (int)$id;

        SchoolEvent::update($eventId, [
            'title'        => $_POST['title'],
            'description'  => $_POST['description'],
            'event_date'   => $_POST['event_date'],
            'start_time'   => $_POST['start_time'] ?? '08:30:00',
            'end_time'     => $_POST['end_time'] ?? '15:30:00',
            'location'     => $_POST['location'] ?? 'Main Campus',
            'audience'     => $_POST['audience'] ?? 'All',
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
        ]);

        Session::setFlash('success', 'Event details updated.');
        Router::redirect(View::url('/admin/cms/events'));
    }

    /**
     * Delete Event
     */
    public function deleteEvent(string $id): void
    {
        SchoolEvent::delete((int)$id);
        Session::setFlash('success', 'Event deleted.');
        Router::redirect(View::url('/admin/cms/events'));
    }

    /**
     * School Activities & Gallery Management
     */
    public function activities(): void
    {
        $activities = SchoolActivity::all();

        View::render('admin.cms.activities', [
            'title'      => 'School Activities & Gallery | Elmwood Admin',
            'activities' => $activities,
        ], 'admin');
    }

    /**
     * Store Activity
     */
    public function storeActivity(): void
    {
        $user = Auth::user();

        $validator = Validator::make($_POST, [
            'title'       => 'required|min:3',
            'category'    => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/cms/activities'));
            return;
        }

        // Handle cover image
        $featuredImage = null;
        if (!empty($_FILES['featured_image']['name']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__, 3) . '/public/assets/uploads/gallery/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $filename = 'act_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $uploadDir . $filename)) {
                    $featuredImage = 'assets/uploads/gallery/' . $filename;
                }
            }
        }

        $activityId = SchoolActivity::create([
            'title'          => $_POST['title'],
            'category'       => $_POST['category'],
            'description'    => $_POST['description'],
            'featured_image' => $featuredImage,
            'activity_date'  => $_POST['activity_date'] ?? date('Y-m-d'),
            'is_published'   => isset($_POST['is_published']) ? 1 : 0,
            'created_by'     => (int)$user['id'],
        ]);

        Session::setFlash('success', 'Activity and gallery entry created.');
        Router::redirect(View::url('/admin/cms/activities'));
    }

    /**
     * Delete Activity
     */
    public function deleteActivity(string $id): void
    {
        SchoolActivity::delete((int)$id);
        Session::setFlash('success', 'Activity entry deleted.');
        Router::redirect(View::url('/admin/cms/activities'));
    }
}
