<?php
/**
 * Parent Portal - Live School Activities Feed, Reactions, Comments & Self-Service Consent
 * Enforces strict parent-child linking, published status, and media consent rules
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Parent;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\AcademicYear;
use App\Models\ActivitySetting;
use App\Models\LiveActivityPost;
use App\Models\ParentModel;
use App\Models\StudentMediaConsent;

class LiveActivityController
{
    private function getParentContext(): ?array
    {
        $user = Auth::user();
        $parent = ParentModel::findByUserId((int)$user['id']);
        if (!$parent || empty($parent['children'])) {
            return null;
        }

        $children = $parent['children'];
        $requestedId = isset($_GET['child_id']) ? (int)$_GET['child_id'] : 0;
        $activeChildId = $requestedId > 0 ? $requestedId : (int)Session::get('parent_active_child_id', 0);
        $activeChild = null;

        foreach ($children as $c) {
            if ((int)$c['id'] === $activeChildId) {
                $activeChild = $c;
                break;
            }
        }

        if ($requestedId > 0 && !$activeChild) {
            Session::setFlash('danger', 'Unauthorized access: You can only view Live Activities for your own linked children.');
            Router::redirect(View::url('/parent/dashboard'));
            exit;
        }

        if (!$activeChild) {
            $activeChild = $children[0];
        }
        Session::set('parent_active_child_id', $activeChild['id']);

        return [
            'user'        => $user,
            'parent'      => $parent,
            'children'    => $children,
            'activeChild' => $activeChild,
            'childIds'    => array_map(fn($ch) => (int)$ch['id'], $children),
        ];
    }

    public function index(): void
    {
        $ctx = $this->getParentContext();
        if (!$ctx) {
            Session::setFlash('info', 'No linked children found on your parent profile.');
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $settings = ActivitySetting::get();
        $isEnabled = (int)($settings['is_module_enabled'] ?? 0) === 1;

        $years = AcademicYear::all();
        $yearId = !empty($_GET['academic_year_id']) ? (int)$_GET['academic_year_id'] : null;
        $termId = !empty($_GET['term_id']) ? (int)$_GET['term_id'] : null;
        $categoryId = !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $feedScope = ($_GET['scope'] ?? 'active_child') === 'all_children' ? 'all_children' : 'active_child';

        $terms = $yearId ? AcademicYear::getTerms($yearId) : [];
        $categories = ActivitySetting::getCategories(true);

        $posts = [];
        if ($isEnabled) {
            $posts = LiveActivityPost::getParentFeed((int)$ctx['parent']['id'], $ctx['childIds'], [
                'student_id'       => $feedScope === 'active_child' ? (int)$ctx['activeChild']['id'] : null,
                'academic_year_id' => $yearId,
                'term_id'          => $termId,
                'category_id'      => $categoryId,
            ]);

            foreach ($posts as $p) {
                LiveActivityPost::recordView(
                    (int)$p['id'],
                    null,
                    (int)$ctx['user']['id'],
                    (int)$ctx['parent']['id'],
                    $feedScope === 'active_child' ? (int)$ctx['activeChild']['id'] : null,
                    'post_view'
                );
            }
        }

        // Load consent records for parent's linked children
        $childConsents = [];
        foreach ($ctx['children'] as $ch) {
            $childConsents[(int)$ch['id']] = StudentMediaConsent::getForStudent((int)$ch['id']);
        }

        // Track current user's active reactions per post
        $myReactions = [];
        if (!empty($posts)) {
            $pIds = array_map(fn($p) => (int)$p['id'], $posts);
            $ph = implode(',', array_fill(0, count($pIds), '?'));
            $rRows = Database::fetchAll("SELECT post_id, reaction_type FROM activity_reactions WHERE user_id = ? AND post_id IN ({$ph})", array_merge([(int)$ctx['user']['id']], $pIds));
            foreach ($rRows as $rr) {
                $myReactions[(int)$rr['post_id']] = $rr['reaction_type'];
            }
        }

        View::render('parent.live_activities.index', [
            'title'         => 'Live School Activities | Elmwood Parent Portal',
            'user'          => $ctx['user'],
            'parent'        => $ctx['parent'],
            'children'      => $ctx['children'],
            'activeChild'   => $ctx['activeChild'],
            'settings'      => $settings,
            'isEnabled'     => $isEnabled,
            'years'         => $years,
            'terms'         => $terms,
            'categories'    => $categories,
            'yearId'        => $yearId,
            'termId'        => $termId,
            'categoryId'    => $categoryId,
            'feedScope'     => $feedScope,
            'posts'         => $posts,
            'childConsents' => $childConsents,
            'myReactions'   => $myReactions,
        ], 'parent');
    }

    public function addComment(string $postId): void
    {
        $ctx = $this->getParentContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }
        $pid = (int)$postId;
        // Verify this parent can actually see this post!
        $visible = LiveActivityPost::getParentFeed((int)$ctx['parent']['id'], $ctx['childIds'], []);
        $allowed = false;
        foreach ($visible as $vp) {
            if ((int)$vp['id'] === $pid) { $allowed = true; break; }
        }
        if (!$allowed) {
            Session::setFlash('danger', 'Unauthorized comment attempt.');
            Router::redirect(View::url('/parent/live-activities'));
            return;
        }

        $res = LiveActivityPost::addComment($pid, (int)$ctx['user']['id'], 'parent', (string)($_POST['comment_text'] ?? ''));
        $msg = $res['success']
            ? ($res['status'] === 'pending' ? 'Your comment was submitted for moderation review.' : 'Comment posted.')
            : $res['message'];
        Session::setFlash($res['success'] ? 'success' : 'danger', $msg);
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/parent/live-activities'));
    }

    public function react(string $postId): void
    {
        $ctx = $this->getParentContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }
        $pid = (int)$postId;
        $visible = LiveActivityPost::getParentFeed((int)$ctx['parent']['id'], $ctx['childIds'], []);
        $allowed = false;
        foreach ($visible as $vp) {
            if ((int)$vp['id'] === $pid) { $allowed = true; break; }
        }
        if (!$allowed) {
            Session::setFlash('danger', 'Unauthorized reaction.');
            Router::redirect(View::url('/parent/live-activities'));
            return;
        }

        LiveActivityPost::toggleReaction($pid, (int)$ctx['user']['id'], (string)($_POST['reaction_type'] ?? 'like'));
        Router::redirect($_SERVER['HTTP_REFERER'] ?? View::url('/parent/live-activities'));
    }

    public function updateConsent(): void
    {
        $ctx = $this->getParentContext();
        if (!$ctx) {
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }
        $cfg = ActivitySetting::get();
        if ((int)($cfg['allow_parent_consent_self_service'] ?? 0) !== 1) {
            Session::setFlash('danger', 'Self-service consent updates are managed exclusively by school administration.');
            Router::redirect(View::url('/parent/live-activities'));
            return;
        }

        $studentId = (int)($_POST['student_id'] ?? 0);
        if (!in_array($studentId, $ctx['childIds'], true)) {
            Session::setFlash('danger', 'Unauthorized: You may only update media consent for your linked child.');
            Router::redirect(View::url('/parent/live-activities'));
            return;
        }

        $payload = $_POST;
        $payload['parent_id'] = (int)$ctx['parent']['id'];
        $payload['granted_by_name'] = trim(($ctx['user']['first_name'] ?? '') . ' ' . ($ctx['user']['last_name'] ?? 'Parent'));

        $res = StudentMediaConsent::saveConsent($studentId, $payload, (int)$ctx['user']['id'], 'parent');
        Session::setFlash($res['success'] ? 'success' : 'danger', $res['success'] ? 'Media consent preference saved and logged.' : $res['message']);
        Router::redirect(View::url('/parent/live-activities?child_id=' . $studentId));
    }
}
