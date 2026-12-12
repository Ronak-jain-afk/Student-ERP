<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display the student directory with combined search and class filtering.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $rawClassId = $request->query('class_id');
        $classId = is_scalar($rawClassId) && $rawClassId !== '' && ctype_digit((string) $rawClassId)
            ? (int) $rawClassId
            : null;

        $classes = SchoolClass::query()
            ->orderBy('name')
            ->get();

        $totalStudents = Student::query()->count();

        $students = Student::query()
            ->with('schoolClass')
            ->filter($search, $classId)
            ->orderByDesc('id')
            ->get();

        $selectedClass = $classId !== null
            ? $classes->firstWhere('id', $classId)
            : null;

        $hasActiveFilters = $search !== '' || $classId !== null;

        return view('students.index', [
            'classes' => $classes,
            'students' => $students,
            'totalStudents' => $totalStudents,
            'search' => $search,
            'classId' => $classId,
            'selectedClass' => $selectedClass,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    /**
     * Validate and store a newly created student record.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::query()->create($request->validated());
        $student->load('schoolClass');

        return redirect()
            ->route('students.index')
            ->with(
                'status',
                sprintf(
                    'Student %s (%s) was added to %s.',
                    $student->name,
                    $student->admission_number,
                    $student->schoolClass->name,
                ),
            );
    }
}
