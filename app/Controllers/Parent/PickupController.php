<?php
/**
 * Parent Pickup Controller
 * Authorised pickup persons, daily QR pass generation, and pickup history
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Parent;

use App\Helpers\Auth;
use App\Helpers\Database;
use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\PickupPerson;
use App\Models\PickupRequest;
use App\Models\PickupQR;
use App\Models\CampusSetting;
use App\Models\LocationSession;

class PickupController
{
    /**
     * Get parent and children context
     */
    private function getContext(): array
    {
        $user = Auth::user();
        $parent = ParentModel::findByUserId((int)$user['id']);

        if (!$parent) {
            Session::setFlash('danger', 'Parent profile not found.');
            Router::redirect(View::url('/login'));
            exit;
        }

        $children = ParentModel::getChildren((int)$parent['id']);
        if (empty($children)) {
            Session::setFlash('info', 'No student accounts are currently linked to your parent portal.');
        }

        // Active child selection
        $activeChildId = isset($_GET['child_id']) ? (int)$_GET['child_id'] : (int)Session::get('parent_active_child_id', 0);
        $activeChild = null;

        if (!empty($children)) {
            foreach ($children as $ch) {
                if ((int)$ch['id'] === $activeChildId) {
                    $activeChild = $ch;
                    break;
                }
            }
            if (!$activeChild) {
                $activeChild = $children[0];
            }
            Session::set('parent_active_child_id', (int)$activeChild['id']);
        }

        return [
            'user'        => $user,
            'parent'      => $parent,
            'children'    => $children,
            'activeChild' => $activeChild,
        ];
    }

    /**
     * Pickup Dashboard & Active Today Pass Overview
     */
    public function index(): void
    {
        $ctx = $this->getContext();
        $activeChild = $ctx['activeChild'];

        $activeRequest = null;
        $authorisedPersons = [];
        $history = [];

        if ($activeChild) {
            $activeRequest = PickupRequest::getActiveForStudent((int)$activeChild['id']);
            $authorisedPersons = PickupPerson::getByStudent((int)$activeChild['id']);
            $history = PickupRequest::getHistoryForStudent((int)$activeChild['id'], 8);
        }

        View::render('parent.pickup.index', [
            'title'             => 'Student Pickup & QR Pass | Elmwood Parent Portal',
            'user'              => $ctx['user'],
            'parent'            => $ctx['parent'],
            'children'          => $ctx['children'],
            'activeChild'       => $activeChild,
            'activeRequest'     => $activeRequest,
            'authorisedPersons' => $authorisedPersons,
            'history'           => $history,
        ], 'parent');
    }

    /**
     * Manage Authorised Pickup Persons
     */
    public function persons(): void
    {
        $ctx = $this->getContext();
        $activeChild = $ctx['activeChild'];

        $authorisedPersons = [];
        if ($activeChild) {
            $authorisedPersons = PickupPerson::getByStudent((int)$activeChild['id']);
        }

        View::render('parent.pickup.persons', [
            'title'             => 'Authorised Pickup Persons | Elmwood Parent Portal',
            'user'              => $ctx['user'],
            'parent'            => $ctx['parent'],
            'children'          => $ctx['children'],
            'activeChild'       => $activeChild,
            'authorisedPersons' => $authorisedPersons,
        ], 'parent');
    }

    /**
     * Store new authorised pickup person
     */
    public function storePerson(): void
    {
        $ctx = $this->getContext();
        $activeChild = $ctx['activeChild'];

        if (!$activeChild) {
            Session::setFlash('danger', 'Please select an active child first.');
            Router::redirect(View::url('/parent/pickup/persons'));
            return;
        }

        $validator = Validator::make($_POST, [
            'full_name'    => 'required|min:3',
            'relationship' => 'required',
            'phone_number' => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/parent/pickup/persons?child_id=' . $activeChild['id']));
            return;
        }

        // Photo upload handling (optional)
        $photoPath = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = dirname(__DIR__, 3) . '/public/assets/uploads/pickups/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $filename = 'pickup_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
                    $photoPath = 'assets/uploads/pickups/' . $filename;
                }
            }
        }

        PickupPerson::create([
            'student_id'   => (int)$activeChild['id'],
            'parent_id'    => (int)$ctx['parent']['id'],
            'full_name'    => $_POST['full_name'],
            'relationship' => $_POST['relationship'],
            'phone_number' => $_POST['phone_number'],
            'id_type'      => $_POST['id_type'] ?? 'National ID',
            'id_number'    => $_POST['id_number'] ?? '',
            'photo'        => $photoPath,
            'is_active'    => 1,
        ]);

        Session::setFlash('success', 'Authorised pickup guardian registered successfully.');
        Router::redirect(View::url('/parent/pickup/persons?child_id=' . $activeChild['id']));
    }

    /**
     * Toggle active status of pickup person
     */
    public function togglePerson(string $id): void
    {
        $personId = (int)$id;
        $ctx = $this->getContext();
        $person = PickupPerson::find($personId);

        if (!$person || (int)$person['parent_id'] !== (int)$ctx['parent']['id']) {
            Session::setFlash('danger', 'Unauthorized action.');
            Router::redirect(View::url('/parent/pickup/persons'));
            return;
        }

        PickupPerson::toggleActive($personId);
        Session::setFlash('success', 'Pickup person authorization status updated.');
        Router::redirect(View::url('/parent/pickup/persons?child_id=' . ($ctx['activeChild']['id'] ?? '')));
    }

    /**
     * Delete an authorised pickup person
     */
    public function deletePerson(string $id): void
    {
        $personId = (int)$id;
        $ctx = $this->getContext();
        $person = PickupPerson::find($personId);

        if (!$person || (int)$person['parent_id'] !== (int)$ctx['parent']['id']) {
            Session::setFlash('danger', 'Unauthorized action.');
            Router::redirect(View::url('/parent/pickup/persons'));
            return;
        }

        PickupPerson::delete($personId);
        Session::setFlash('success', 'Authorised pickup person removed.');
        Router::redirect(View::url('/parent/pickup/persons?child_id=' . ($ctx['activeChild']['id'] ?? '')));
    }

    /**
     * Create / Request today's student pickup pass
     */
    public function createRequest(): void
    {
        $ctx = $this->getContext();
        $activeChild = $ctx['activeChild'];

        if (!$activeChild) {
            Session::setFlash('danger', 'No student selected.');
            Router::redirect(View::url('/parent/pickup'));
            return;
        }

        $pickupPersonId = !empty($_POST['pickup_person_id']) ? (int)$_POST['pickup_person_id'] : null;
        $notes = !empty($_POST['notes']) ? trim($_POST['notes']) : null;
        $date = date('Y-m-d');

        // Check if an active request already exists for today
        $existing = PickupRequest::getActiveForStudent((int)$activeChild['id'], $date);
        if ($existing && $existing['status'] !== 'Student Handover Completed') {
            Session::setFlash('info', 'An active pickup pass already exists for today.');
            Router::redirect(View::url('/parent/pickup/pass/' . $existing['id']));
            return;
        }

        // Create new request
        $requestId = PickupRequest::create([
            'student_id'       => (int)$activeChild['id'],
            'parent_id'        => (int)$ctx['parent']['id'],
            'pickup_person_id' => $pickupPersonId,
            'pickup_date'      => $date,
            'status'           => 'Pickup Requested',
            'notes'            => $notes,
        ]);

        // Generate QR code token
        PickupQR::generate($requestId, (int)$activeChild['id']);

        Session::setFlash('success', 'Pickup pass generated successfully! Present this QR code at the security gate.');
        Router::redirect(View::url('/parent/pickup/pass/' . $requestId));
    }

    /**
     * Dedicated Full-screen Mobile Digital Pickup Pass
     */
    public function showPass(string $id): void
    {
        $requestId = (int)$id;
        $ctx = $this->getContext();
        $request = PickupRequest::find($requestId);

        if (!$request || (int)$request['parent_id'] !== (int)$ctx['parent']['id']) {
            Session::setFlash('danger', 'Pickup pass not found or access denied.');
            Router::redirect(View::url('/parent/pickup'));
            return;
        }

        // Get QR Token details
        $qrRecord = Database::fetch("SELECT * FROM pickup_qr_authorisations WHERE pickup_request_id = ? LIMIT 1", [$requestId]);
        if (!$qrRecord) {
            $qrData = PickupQR::generate($requestId, (int)$request['student_id']);
            $qrRecord = Database::fetch("SELECT * FROM pickup_qr_authorisations WHERE id = ? LIMIT 1", [$qrData['id']]);
        }

        // Token string for QR display
        $tokenString = 'EIS-PK-' . date('Ymd', strtotime($request['pickup_date'])) . '-' . ($qrRecord['original_token_hint'] ?? 'PASS');
        $campus = CampusSetting::get();

        View::render('parent.pickup.pass', [
            'title'       => 'Student Pickup Pass | Elmwood Parent Portal',
            'user'        => $ctx['user'],
            'parent'      => $ctx['parent'],
            'children'    => $ctx['children'],
            'activeChild' => $ctx['activeChild'],
            'request'     => $request,
            'qrRecord'    => $qrRecord,
            'tokenString' => $tokenString,
            'campus'      => $campus,
        ], 'parent');
    }

    /**
     * AJAX: Record live GPS update from parent
     */
    public function updateLocation(): void
    {
        header('Content-Type: application/json');

        $ctx = $this->getContext();
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        
        $requestId = (int)($input['request_id'] ?? 0);
        $lat = (float)($input['latitude'] ?? 0);
        $lng = (float)($input['longitude'] ?? 0);
        $accuracy = isset($input['accuracy']) ? (float)$input['accuracy'] : null;
        $speed = isset($input['speed']) ? (float)$input['speed'] : null;

        if ($requestId <= 0 || ($lat === 0.0 && $lng === 0.0)) {
            echo json_encode(['success' => false, 'message' => 'Invalid location coordinates or request ID.']);
            exit;
        }

        $res = LocationSession::recordUpdate(
            $requestId,
            (int)$ctx['parent']['id'],
            $lat,
            $lng,
            $accuracy,
            $speed
        );

        echo json_encode([
            'success' => true,
            'data'    => $res,
        ]);
        exit;
    }

    /**
     * AJAX: Stop location session
     */
    public function stopLocation(): void
    {
        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $requestId = (int)($input['request_id'] ?? 0);

        if ($requestId > 0) {
            LocationSession::stopSession($requestId);
        }

        echo json_encode(['success' => true, 'message' => 'Location sharing stopped.']);
        exit;
    }

    /**
     * Parent Morning Drop-Off Sign-in
     */
    public function signInDropOff(): void
    {
        $ctx = $this->getContext();
        $childId = (int)($_POST['child_id'] ?? 0);
        $remarks = trim((string)($_POST['remarks'] ?? ''));

        // Security check: verify child is linked to this parent
        $child = null;
        foreach ($ctx['children'] as $ch) {
            if ((int)$ch['id'] === $childId) {
                $child = $ch;
                break;
            }
        }

        if (!$child) {
            Session::setFlash('danger', 'You can only sign in children linked to your parent portal account.');
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $res = \App\Models\StudentDropOff::record([
            'student_id'           => $childId,
            'school_date'          => date('Y-m-d'),
            'sign_in_time'         => date('H:i:s'),
            'signed_in_by_user_id' => (int)$ctx['user']['id'],
            'signed_in_by_name'    => $ctx['user']['first_name'] . ' ' . $ctx['user']['last_name'] . ' (Parent)',
            'signed_in_by_role'    => 'parent',
            'sign_in_method'       => 'Parent',
            'remarks'              => $remarks,
        ]);

        if ($res['success']) {
            Session::setFlash('success', "Attendance marked successfully! Your child {$child['first_name']} {$child['last_name']} has been Checked in at " . date('h:i A') . " and updated on the teacher's daily attendance register.");

            // Notify student class teacher
            \App\Models\Notification::sendToStudentClassTeacher(
                $childId,
                "Attendance Marked: {$child['first_name']} {$child['last_name']}",
                "Parent marked student Present on today's class register upon arrival at " . date('h:i A') . ".",
                'success',
                'fa-clipboard-check',
                '/teacher/attendance?class_id=' . (int)$child['current_class_id']
            );
        } else {
            Session::setFlash('warning', $res['message']);
        }

        Router::redirect(View::url('/parent/dashboard?child_id=' . $childId));
    }

    /**
     * Parent Confirms Coming to Pick Up Child (Self-Pickup)
     * Parent simply clicks one button on the dashboard:
     * - Admin and teachers are notified immediately
     * - No QR code and no password generated
     */
    public function confirmParentComing(): void
    {
        $ctx = $this->getContext();
        $childId = (int)($_POST['child_id'] ?? ($ctx['activeChild']['id'] ?? 0));
        $notes = !empty($_POST['notes']) ? trim((string)$_POST['notes']) : null;
        $date = date('Y-m-d');

        // Security check: verify child is linked to this parent
        $child = null;
        foreach ($ctx['children'] as $ch) {
            if ((int)$ch['id'] === $childId) {
                $child = $ch;
                break;
            }
        }

        if (!$child) {
            Session::setFlash('danger', 'You are not authorized to initiate pickup for this student.');
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        // Check for existing active request today
        $existing = PickupRequest::getActiveForStudent($childId, $date);
        if ($existing && $existing['status'] !== 'Student Handover Completed' && $existing['status'] !== 'Pickup Cancelled') {
            $requestId = (int)$existing['id'];
            PickupRequest::updateStatus($requestId, 'Parent on the Way', (int)$ctx['user']['id'], 'Parent confirmed coming to pick up child');
            if ($notes) {
                Database::getConnection()->prepare("UPDATE pickup_requests SET notes = ?, pickup_person_id = NULL WHERE id = ?")->execute([$notes, $requestId]);
            } else {
                Database::getConnection()->prepare("UPDATE pickup_requests SET pickup_person_id = NULL WHERE id = ?")->execute([$requestId]);
            }
        } else {
            // Create new request with pickup_person_id = NULL (Parent self-pickup)
            // Notice: NO QR code and NO password generated!
            $requestId = PickupRequest::create([
                'student_id'       => $childId,
                'parent_id'        => (int)$ctx['parent']['id'],
                'pickup_person_id' => null,
                'pickup_date'      => $date,
                'status'           => 'Parent on the Way',
                'notes'            => $notes,
                'user_id'          => (int)$ctx['user']['id'],
            ]);
        }

        // Notify school administration and teachers immediately
        $parentName = $ctx['user']['first_name'] . ' ' . $ctx['user']['last_name'];
        $childName = $child['first_name'] . ' ' . $child['last_name'];
        $className = $child['class_name'] . ($child['class_nickname'] ? ' (' . $child['class_nickname'] . ')' : '');

        // 1. Notify Admin, Head Teacher, Reception, Gate Security
        \App\Models\Notification::sendToRoles(
            ['super_admin', 'head_teacher', 'receptionist', 'security'],
            "Parent Coming for Pickup: {$childName}",
            "Parent {$parentName} has confirmed they are coming to pick up {$childName} ({$className}) at " . date('h:i A') . ". Please prepare the student for dismissal.",
            'info',
            'fa-car-side',
            '/admin/pickup'
        );

        // 2. Notify Classroom Teacher and allocated teachers
        \App\Models\Notification::sendToStudentTeachers(
            $childId,
            "Parent Coming to Collect {$childName}",
            "Parent {$parentName} has confirmed they are coming to pick up {$childName} from {$className} today. Please have the student ready for dismissal.",
            'info',
            'fa-user-check',
            '/teacher/dashboard'
        );

        // 3. Activate GPS Location Tracking Session & Record Initial Coordinates if provided
        $lat = isset($_POST['latitude']) && $_POST['latitude'] !== '' ? (float)$_POST['latitude'] : 0.0;
        $lng = isset($_POST['longitude']) && $_POST['longitude'] !== '' ? (float)$_POST['longitude'] : 0.0;
        $acc = isset($_POST['accuracy']) && $_POST['accuracy'] !== '' ? (float)$_POST['accuracy'] : null;

        if ($lat !== 0.0 && $lng !== 0.0) {
            LocationSession::recordUpdate($requestId, (int)$ctx['parent']['id'], $lat, $lng, $acc);
        } else {
            LocationSession::getOrCreate($requestId, (int)$ctx['parent']['id']);
        }

        Session::setFlash('success', "Pickup confirmed! GPS Approaching Radar active. School administration and {$childName}'s teachers have been notified.");
        Router::redirect(View::url('/parent/dashboard?child_id=' . $childId));
    }

    /**
     * Parent Marks "I Have Arrived at Campus Gate"
     */
    public function parentArrived(): void
    {
        $ctx = $this->getContext();
        $childId = (int)($_POST['child_id'] ?? ($ctx['activeChild']['id'] ?? 0));
        $date = date('Y-m-d');

        $child = null;
        foreach ($ctx['children'] as $ch) {
            if ((int)$ch['id'] === $childId) {
                $child = $ch;
                break;
            }
        }

        if (!$child) {
            Session::setFlash('danger', 'Student profile not found.');
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $existing = PickupRequest::getActiveForStudent($childId, $date);
        if ($existing && $existing['status'] !== 'Student Handover Completed' && $existing['status'] !== 'Pickup Cancelled') {
            PickupRequest::updateStatus((int)$existing['id'], 'Parent on Campus', (int)$ctx['user']['id'], 'Parent arrived at campus gate');

            $parentName = $ctx['user']['first_name'] . ' ' . $ctx['user']['last_name'];
            $childName = $child['first_name'] . ' ' . $child['last_name'];
            $className = $child['class_name'] . ($child['class_nickname'] ? ' (' . $child['class_nickname'] . ')' : '');

            // Notify gate security, receptionist, admin
            \App\Models\Notification::sendToRoles(
                ['super_admin', 'head_teacher', 'receptionist', 'security'],
                "PARENT AT GATE: {$childName}",
                "Parent {$parentName} has arrived at the campus gate to collect {$childName} ({$className}).",
                'warning',
                'fa-door-open',
                '/security/scanner'
            );

            // Notify classroom teachers
            \App\Models\Notification::sendToStudentTeachers(
                $childId,
                "PARENT AT GATE: {$childName}",
                "Parent {$parentName} is now waiting at the campus gate to collect {$childName}.",
                'warning',
                'fa-door-open',
                '/teacher/dashboard'
            );

            Session::setFlash('success', "Gate arrival recorded! Security and teachers have been notified that you have reached the campus gate.");
        }

        Router::redirect(View::url('/parent/dashboard?child_id=' . $childId));
    }

    /**
     * Authorize Someone Else to Pick Up Child (Generates QR Code & Verification Password)
     */
    public function delegatePickup(): void
    {
        $ctx = $this->getContext();
        $childId = (int)($_POST['child_id'] ?? ($ctx['activeChild']['id'] ?? 0));
        $date = date('Y-m-d');

        $child = null;
        foreach ($ctx['children'] as $ch) {
            if ((int)$ch['id'] === $childId) {
                $child = $ch;
                break;
            }
        }

        if (!$child) {
            Session::setFlash('danger', 'Student profile not found.');
            Router::redirect(View::url('/parent/dashboard'));
            return;
        }

        $pickupPersonId = !empty($_POST['pickup_person_id']) ? (int)$_POST['pickup_person_id'] : null;

        // If parent entered a new delegate on the fly
        if (!$pickupPersonId && !empty($_POST['new_person_name'])) {
            $name = trim((string)$_POST['new_person_name']);
            $rel = trim((string)($_POST['new_person_relation'] ?? 'Authorised Collector'));
            $phone = trim((string)($_POST['new_person_phone'] ?? ''));
            $idType = trim((string)($_POST['new_person_id_type'] ?? 'National ID'));
            $idNumber = trim((string)($_POST['new_person_id_number'] ?? ''));

            if (!empty($name) && !empty($phone)) {
                $pickupPersonId = PickupPerson::create([
                    'student_id'   => $childId,
                    'parent_id'    => (int)$ctx['parent']['id'],
                    'full_name'    => $name,
                    'relationship' => $rel,
                    'phone_number' => $phone,
                    'id_type'      => $idType,
                    'id_number'    => $idNumber,
                    'is_active'    => 1,
                ]);
            }
        }

        if (!$pickupPersonId) {
            Session::setFlash('danger', 'Please select or enter the authorized person who is coming for the child.');
            Router::redirect(View::url('/parent/dashboard?child_id=' . $childId));
            return;
        }

        $person = PickupPerson::find($pickupPersonId);
        $personName = $person ? $person['full_name'] : 'Authorized Collector';
        $personRel = $person ? $person['relationship'] : 'Collector';

        // Custom or auto password
        $customPassword = !empty($_POST['verification_password']) ? trim((string)$_POST['verification_password']) : null;
        $notes = !empty($_POST['notes']) ? trim((string)$_POST['notes']) : null;

        // Check if an active request already exists today
        $existing = PickupRequest::getActiveForStudent($childId, $date);
        if ($existing && $existing['status'] !== 'Student Handover Completed' && $existing['status'] !== 'Pickup Cancelled') {
            $requestId = (int)$existing['id'];
            Database::getConnection()->prepare("
                UPDATE pickup_requests 
                SET pickup_person_id = ?, notes = ?, status = 'Pickup Requested', updated_at = NOW()
                WHERE id = ?
            ")->execute([$pickupPersonId, $notes, $requestId]);
        } else {
            $requestId = PickupRequest::create([
                'student_id'       => $childId,
                'parent_id'        => (int)$ctx['parent']['id'],
                'pickup_person_id' => $pickupPersonId,
                'pickup_date'      => $date,
                'status'           => 'Pickup Requested',
                'notes'            => $notes,
                'user_id'          => (int)$ctx['user']['id'],
            ]);
        }

        // GENERATE QR CODE AND VERIFICATION PASSWORD
        $qrData = PickupQR::generate($requestId, $childId, 8, $customPassword);
        $password = $qrData['pickup_password'];

        // Notify Admins, Gate Security, and Teachers
        $parentName = $ctx['user']['first_name'] . ' ' . $ctx['user']['last_name'];
        $childName = $child['first_name'] . ' ' . $child['last_name'];
        $className = $child['class_name'] . ($child['class_nickname'] ? ' (' . $child['class_nickname'] . ')' : '');

        \App\Models\Notification::sendToRoles(
            ['super_admin', 'head_teacher', 'receptionist', 'security'],
            "DELEGATED PICKUP PASS: {$childName}",
            "Parent {$parentName} has authorized {$personName} ({$personRel}) to collect {$childName} ({$className}). Verification Password: {$password}.",
            'info',
            'fa-shield-halved',
            '/admin/pickup'
        );

        \App\Models\Notification::sendToStudentTeachers(
            $childId,
            "Authorized Pickup: {$childName}",
            "Parent {$parentName} has authorized {$personName} ({$personRel}) to collect {$childName} from {$className} today.",
            'info',
            'fa-shield-cat',
            '/teacher/dashboard'
        );

        Session::setFlash('success', "Authorized pickup pass generated! Verification Password: {$password}. Give this QR code and password to {$personName} for verification at the gate.");
        Router::redirect(View::url('/parent/pickup/pass/' . $requestId));
    }

    /**
     * Legacy / Shortcut ON MY WAY Action (falls back to confirmParentComing or delegatePickup)
     */
    public function onMyWay(): void
    {
        $pickupPersonId = !empty($_POST['pickup_person_id']) ? (int)$_POST['pickup_person_id'] : null;
        if ($pickupPersonId) {
            $this->delegatePickup();
        } else {
            $this->confirmParentComing();
        }
    }

    /**
     * Parent Movement History for Linked Children
     */
    public function movementHistory(): void
    {
        $ctx = $this->getContext();
        $activeChild = $ctx['activeChild'];
        $childId = (int)($activeChild['id'] ?? 0);

        $dropOffs = [];
        $pickups = [];

        if ($childId > 0) {
            $dropOffs = \App\Models\StudentDropOff::getHistoryForStudent($childId, 100);
            $pickups = PickupRequest::getHistoryForStudent($childId, 100);
        }

        View::render('parent.movement_history', [
            'title'       => 'Student Movement History | Elmwood Parent Portal',
            'user'        => $ctx['user'],
            'parent'      => $ctx['parent'],
            'children'    => $ctx['children'],
            'activeChild' => $activeChild,
            'dropOffs'    => $dropOffs,
            'pickups'     => $pickups,
        ], 'parent');
    }

    /**
     * Cancel / Revoke pickup pass
     */
    public function cancelRequest(string $id): void
    {
        $requestId = (int)$id;
        $ctx = $this->getContext();
        $request = PickupRequest::find($requestId);

        if (!$request || (int)$request['parent_id'] !== (int)$ctx['parent']['id']) {
            Session::setFlash('danger', 'Unauthorized action.');
            Router::redirect(View::url('/parent/pickup'));
            return;
        }

        $reason = trim((string)($_POST['cancellation_reason'] ?? 'Cancelled by parent'));
        PickupRequest::cancel($requestId, $reason, (int)$ctx['user']['id']);

        // Notify school of cancellation
        $parentName = $ctx['user']['first_name'] . ' ' . $ctx['user']['last_name'];
        $childName = $request['student_first_name'] . ' ' . $request['student_last_name'];
        \App\Models\Notification::sendToRoles(
            ['super_admin', 'head_teacher', 'receptionist', 'security'],
            "Pickup Cancelled: {$childName}",
            "Parent {$parentName} has cancelled the pickup request for {$childName}.",
            'warning',
            'fa-ban',
            '/admin/pickup'
        );

        Session::setFlash('info', 'Pickup pass has been revoked and marked cancelled.');
        Router::redirect(View::url('/parent/pickup?child_id=' . $request['student_id']));
    }
}
