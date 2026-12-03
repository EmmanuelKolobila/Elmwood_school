<?php
/**
 * Parent Communication Controller
 * Announcements and broadcast inbox for parents
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Parent;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\View;
use App\Models\Message;
use App\Models\WebsiteAnnouncement;
use App\Models\ParentModel;

class CommunicationController
{
    /**
     * Parent Announcements & Messages Feed
     */
    public function announcements(): void
    {
        $user = Auth::user();
        $parent = ParentModel::findByUserId((int)$user['id']);
        $children = $parent ? ParentModel::getChildren((int)$parent['id']) : [];
        $activeChildId = $_GET['child_id'] ?? ($children[0]['id'] ?? 0);
        $activeChild = null;
        foreach ($children as $c) {
            if ((int)$c['id'] === (int)$activeChildId) {
                $activeChild = $c;
                break;
            }
        }
        if (!$activeChild && !empty($children)) {
            $activeChild = $children[0];
        }

        // 1. Fetch public/school active announcements
        $schoolAnnouncements = WebsiteAnnouncement::all(true);

        // 2. Fetch direct broadcast messages received by this parent user
        $messages = Message::forUser((int)$user['id'], 30);

        View::render('parent.communication.index', [
            'title'               => 'Announcements & Messages | Elmwood Parent Portal',
            'user'                => $user,
            'parent'              => $parent,
            'children'            => $children,
            'activeChild'         => $activeChild,
            'schoolAnnouncements' => $schoolAnnouncements,
            'messages'            => $messages,
        ], 'parent');
    }

    /**
     * Mark message as read
     */
    public function markRead(string $id): void
    {
        $user = Auth::user();
        Message::markAsRead((int)$id, (int)$user['id']);
        Router::redirect(View::url('/parent/announcements'));
    }
}
