<?php
/**
 * Admin Communication Controller
 * Bulk broadcast messaging, announcements, and website inquiries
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
use App\Models\Message;
use App\Models\SchoolClass;
use App\Models\WebsiteAnnouncement;

class CommunicationController
{
    /**
     * Broadcast Messages Management
     */
    public function messages(): void
    {
        $messages = Message::all(60);
        $classes = SchoolClass::all();
        $parents = Database::fetchAll("
            SELECT p.id, p.user_id, u.first_name, u.last_name, u.email, u.phone 
            FROM parents p 
            JOIN users u ON u.id = p.user_id 
            ORDER BY u.last_name ASC
        ");

        View::render('admin.communication.messages', [
            'title'    => 'Bulk Messaging & Broadcasts | Elmwood Admin',
            'messages' => $messages,
            'classes'  => $classes,
            'parents'  => $parents,
        ], 'admin');
    }

    /**
     * Send Bulk Broadcast Message
     */
    public function sendMessage(): void
    {
        $user = Auth::user();

        $validator = Validator::make($_POST, [
            'recipient_group' => 'required',
            'title'           => 'required|min:3|max:150',
            'content'         => 'required|min:5',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/communication/messages'));
            return;
        }

        // Handle optional file attachment
        $attachmentPath = null;
        if (!empty($_FILES['attachment']['name']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__, 3) . '/public/assets/uploads/attachments/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'zip'], true)) {
                $filename = 'attach_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDir . $filename)) {
                    $attachmentPath = 'assets/uploads/attachments/' . $filename;
                }
            }
        }

        $messageId = Message::send([
            'sender_id'          => (int)$user['id'],
            'recipient_group'    => $_POST['recipient_group'],
            'class_id'           => !empty($_POST['class_id']) ? (int)$_POST['class_id'] : null,
            'individual_user_id' => !empty($_POST['individual_user_id']) ? (int)$_POST['individual_user_id'] : null,
            'title'              => $_POST['title'],
            'content'            => $_POST['content'],
            'attachment_path'    => $attachmentPath,
        ]);

        Session::setFlash('success', 'Broadcast message dispatched successfully to target recipients.');
        Router::redirect(View::url('/admin/communication/messages/view/' . $messageId));
    }

    /**
     * View Dispatched Message Details & Read Status
     */
    public function viewMessage(string $id): void
    {
        $messageId = (int)$id;
        $message = Message::find($messageId);

        if (!$message) {
            Session::setFlash('danger', 'Message not found.');
            Router::redirect(View::url('/admin/communication/messages'));
            return;
        }

        $recipients = Message::getRecipients($messageId);

        View::render('admin.communication.view_message', [
            'title'      => 'Message Details & Read Receipts | Elmwood Admin',
            'message'    => $message,
            'recipients' => $recipients,
        ], 'admin');
    }

    /**
     * Website & Portal Announcements Management
     */
    public function announcements(): void
    {
        $announcements = WebsiteAnnouncement::all();

        View::render('admin.communication.announcements', [
            'title'         => 'School Announcements | Elmwood Admin',
            'announcements' => $announcements,
        ], 'admin');
    }

    /**
     * Store new announcement
     */
    public function storeAnnouncement(): void
    {
        $validator = Validator::make($_POST, [
            'title'   => 'required|min:3',
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/communication/announcements'));
            return;
        }

        WebsiteAnnouncement::create([
            'title'         => $_POST['title'],
            'content'       => $_POST['content'],
            'badge'         => $_POST['badge'] ?? 'Notice',
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active'     => isset($_POST['is_active']) ? 1 : 0,
            'start_date'    => $_POST['start_date'] ?? date('Y-m-d'),
            'end_date'      => $_POST['end_date'] ?? date('Y-m-d', strtotime('+30 days')),
        ]);

        Session::setFlash('success', 'Announcement published successfully.');
        Router::redirect(View::url('/admin/communication/announcements'));
    }

    /**
     * Update announcement
     */
    public function updateAnnouncement(string $id): void
    {
        $annId = (int)$id;

        WebsiteAnnouncement::update($annId, [
            'title'         => $_POST['title'],
            'content'       => $_POST['content'],
            'badge'         => $_POST['badge'] ?? 'Notice',
            'display_order' => (int)($_POST['display_order'] ?? 0),
            'is_active'     => isset($_POST['is_active']) ? 1 : 0,
            'start_date'    => $_POST['start_date'],
            'end_date'      => $_POST['end_date'],
        ]);

        Session::setFlash('success', 'Announcement updated successfully.');
        Router::redirect(View::url('/admin/communication/announcements'));
    }

    /**
     * Delete announcement
     */
    public function deleteAnnouncement(string $id): void
    {
        WebsiteAnnouncement::delete((int)$id);
        Session::setFlash('success', 'Announcement deleted.');
        Router::redirect(View::url('/admin/communication/announcements'));
    }

    /**
     * Website Contact Inquiries Inbox
     */
    public function inquiries(): void
    {
        $inquiries = Database::fetchAll("
            SELECT * FROM notifications 
            WHERE icon = 'fa-envelope' 
            ORDER BY created_at DESC 
            LIMIT 50
        ");

        View::render('admin.communication.inquiries', [
            'title'     => 'Public Website Inquiries | Elmwood Admin',
            'inquiries' => $inquiries,
        ], 'admin');
    }
}
