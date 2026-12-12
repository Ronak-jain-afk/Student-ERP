<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display the student directory with combined search and class filtering.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $rawSearch = $request->query('search');
        $search = is_scalar($rawSearch) ? Str::trim((string) $rawSearch) : '';

        $rawClassId = $request->query('class_id');
        $classId = is_scalar($rawClassId) && $rawClassId !== '' && ctype_digit((string) $rawClassId)
            ? (int) $rawClassId
            : null;

        $classes = SchoolClass::query()
            ->orderBy('name')
            ->get();

        $students = Student::query()
            ->with('schoolClass')
            ->filter($search, $classId)
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        if ($students->total() > 0 && $students->currentPage() > $students->lastPage()) {
            return redirect()->to($students->url($students->lastPage()));
        }

        $hasActiveFilters = $search !== '' || $classId !== null;
        $totalStudents = $hasActiveFilters
            ? Student::query()->count()
            : $students->total();

        $selectedClass = $classId !== null
            ? $classes->firstWhere('id', $classId)
            : null;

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
        try {
            $student = Student::query()->create($request->validated());
        } catch (UniqueConstraintViolationException) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'admission_number' => 'This admission number already exists. Please use a different admission number.',
                ]);
        }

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
