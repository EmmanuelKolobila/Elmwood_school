<?php
/**
 * Academic Calendar Controller (Years & Terms)
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Router;
use App\Helpers\Session;
use App\Helpers\Validator;
use App\Helpers\View;
use App\Models\AcademicYear;
use Throwable;

class AcademicCalendarController
{
    /**
     * View all academic years and terms
     */
    public function index(): void
    {
        $years = AcademicYear::all();
        $currentYear = AcademicYear::getCurrent();
        $currentTerm = AcademicYear::getCurrentTerm();

        View::render('admin.calendar.index', [
            'title'       => 'Academic Calendar & Terms | Elmwood School',
            'years'       => $years,
            'currentYear' => $currentYear,
            'currentTerm' => $currentTerm,
        ], 'admin');
    }

    /**
     * Store new academic year
     */
    public function storeYear(): void
    {
        $validator = Validator::make($_POST, [
            'name'       => 'required|max:40',
            'start_date' => 'required',
            'end_date'   => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/calendar'));
            return;
        }

        try {
            AcademicYear::create([
                'name'       => trim($_POST['name']),
                'start_date' => $_POST['start_date'],
                'end_date'   => $_POST['end_date'],
                'is_current' => isset($_POST['is_current']),
            ]);

            Session::setFlash('success', "Academic year '{$_POST['name']}' created successfully!");
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Failed to create academic year: ' . $e->getMessage());
        }

        Router::redirect(View::url('/admin/calendar'));
    }

    /**
     * Set current academic year
     */
    public function setCurrentYear(string $id): void
    {
        try {
            AcademicYear::setCurrent((int)$id);
            Session::setFlash('success', 'Current academic year updated!');
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error updating academic year.');
        }

        Router::redirect(View::url('/admin/calendar'));
    }

    /**
     * Store term for an academic year
     */
    public function storeTerm(): void
    {
        $validator = Validator::make($_POST, [
            'academic_year_id' => 'required|numeric',
            'name'             => 'required|max:40',
            'term_number'      => 'required|numeric',
            'start_date'       => 'required',
            'end_date'         => 'required',
        ]);

        if ($validator->fails()) {
            Session::setFlash('danger', $validator->firstError());
            Router::redirect(View::url('/admin/calendar'));
            return;
        }

        try {
            AcademicYear::createTerm([
                'academic_year_id' => (int)$_POST['academic_year_id'],
                'name'             => trim($_POST['name']),
                'term_number'      => (int)$_POST['term_number'],
                'start_date'       => $_POST['start_date'],
                'end_date'         => $_POST['end_date'],
                'is_current'       => isset($_POST['is_current']),
            ]);

            Session::setFlash('success', "Term '{$_POST['name']}' added successfully!");
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Failed to add term: ' . $e->getMessage());
        }

        Router::redirect(View::url('/admin/calendar'));
    }

    /**
     * Set current active term
     */
    public function setCurrentTerm(string $id): void
    {
        try {
            AcademicYear::setCurrentTerm((int)$id);
            Session::setFlash('success', 'Active academic term updated successfully!');
        } catch (Throwable $e) {
            Session::setFlash('danger', 'Error updating active term.');
        }

        Router::redirect(View::url('/admin/calendar'));
    }
}
