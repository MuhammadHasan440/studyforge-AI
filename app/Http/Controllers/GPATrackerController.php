<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GPATrackerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display GPA Dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $semesters = $user->semesters()->with('courses')->orderBy('year', 'desc')->get();
        $activeSemester = $user->active_semester;
        
        $stats = [
            'cgpa' => $user->cgpa,
            'total_credits' => $user->total_completed_credits,
            'total_courses' => $user->total_completed_courses,
            'semester_count' => $semesters->count(),
        ];
        
        return view('gpa.index', compact('user', 'semesters', 'activeSemester', 'stats'));
    }

    /**
     * Show form to create semester
     */
    public function createSemester()
    {
        return view('gpa.create-semester');
    }

    /**
     * Store new semester
     */
    public function storeSemester(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:2100',
            'status' => 'required|in:active,completed,planned',
        ]);

        // Deactivate other semesters if this one is active
        if ($validated['status'] === 'active') {
            Semester::where('user_id', Auth::id())->update(['status' => 'planned']);
        }

        $semester = Semester::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'year' => $validated['year'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('gpa.show', $semester)
            ->with('success', 'Semester created successfully!');
    }

    /**
     * Show form to create course
     */
    public function createCourse()
    {
        $semesters = Auth::user()->semesters()->orderBy('year', 'desc')->get();
        return view('gpa.create-course', compact('semesters'));
    }

    /**
     * Store new course
     */
    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:50',
            'credit_hours' => 'required|integer|min:1|max:6',
            'marks' => 'nullable|integer|min:0|max:100',
            'grade' => 'nullable|string|in:A+,A,A-,B+,B,B-,C+,C,D,F',
        ]);

        // Auto-calculate grade from marks if provided
        if ($validated['marks'] && !$validated['grade']) {
            $validated['grade'] = Course::getGradeFromMarks($validated['marks']);
        }

        // Calculate grade points
        $validated['grade_points'] = Course::getGradePoints($validated['grade']);
        $validated['user_id'] = Auth::id();

        $course = Course::create($validated);

        return redirect()->route('gpa.show', $course->semester_id)
            ->with('success', 'Course added successfully!');
    }

    /**
     * Show semester details
     */
    public function showSemester(Semester $semester)
    {
        if ($semester->user_id !== Auth::id()) {
            abort(403);
        }

        $courses = $semester->courses;
        $gpa = $semester->gpa;
        $totalCredits = $semester->total_credits;
        
        return view('gpa.show-semester', compact('semester', 'courses', 'gpa', 'totalCredits'));
    }

    /**
     * Update course
     */
    public function updateCourse(Request $request, Course $course)
    {
        if ($course->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:50',
            'credit_hours' => 'required|integer|min:1|max:6',
            'marks' => 'nullable|integer|min:0|max:100',
            'grade' => 'nullable|string|in:A+,A,A-,B+,B,B-,C+,C,D,F',
        ]);

        if ($validated['marks'] && !$validated['grade']) {
            $validated['grade'] = Course::getGradeFromMarks($validated['marks']);
        }

        $validated['grade_points'] = Course::getGradePoints($validated['grade']);
        
        $course->update($validated);

        return redirect()->route('gpa.show', $course->semester_id)
            ->with('success', 'Course updated successfully!');
    }

    /**
     * Delete course
     */
    public function destroyCourse(Course $course)
    {
        if ($course->user_id !== Auth::id()) {
            abort(403);
        }

        $semesterId = $course->semester_id;
        $course->delete();

        return redirect()->route('gpa.show', $semesterId)
            ->with('success', 'Course deleted successfully!');
    }

    /**
     * Delete semester
     */
    public function destroySemester(Semester $semester)
    {
        if ($semester->user_id !== Auth::id()) {
            abort(403);
        }

        $semester->delete();

        return redirect()->route('gpa.index')
            ->with('success', 'Semester deleted successfully!');
    }
}