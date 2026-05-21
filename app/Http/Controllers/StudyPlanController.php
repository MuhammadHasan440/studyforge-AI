<?php

namespace App\Http\Controllers;

use App\Models\StudyPlan;
use App\Services\AI\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class StudyPlanController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->middleware('auth');
        $this->aiService = $aiService;
    }

    /**
     * Display list of user's study plans
     */
    public function index()
    {
        $studyPlans = Auth::user()
            ->studyPlans()
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('study-plans.index', compact('studyPlans'));
    }

    /**
     * Show form to create new study plan
     */
    public function create()
    {
        return view('study-plans.create');
    }

    /**
     * Generate AI study plan
     */
    public function store(Request $request)
    {
        // Get raw input for subjects and weak_subjects
        $subjectsRaw = $request->input('subjects');
        $weakSubjectsRaw = $request->input('weak_subjects');
        
        // Decode JSON strings to arrays
        $subjects = is_string($subjectsRaw) ? json_decode($subjectsRaw, true) : $subjectsRaw;
        $weakSubjects = is_string($weakSubjectsRaw) ? json_decode($weakSubjectsRaw, true) : $weakSubjectsRaw;
        
        // If still not array, set to empty array
        if (!is_array($subjects)) {
            $subjects = [];
        }
        if (!is_array($weakSubjects)) {
            $weakSubjects = [];
        }
        
        // Validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'exam_date' => 'nullable|date|after:today',
            'study_hours_per_day' => 'required|integer|min:1|max:16',
            'goal' => 'required|string|max:1000',
        ]);
        
        // Add processed arrays to validated data
        $validated['subjects'] = $subjects;
        $validated['weak_subjects'] = $weakSubjects;
        
        // Validate subjects after decoding
        if (empty($validated['subjects'])) {
            return back()->withErrors(['subjects' => 'Please add at least one subject.'])->withInput();
        }

        // Calculate total days if exam date provided
        $totalDays = null;
        if ($validated['exam_date']) {
            $totalDays = Carbon::now()->diffInDays(Carbon::parse($validated['exam_date']));
        }

        // Create initial study plan record
        $studyPlan = StudyPlan::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'exam_date' => $validated['exam_date'] ?? null,
            'total_days' => $totalDays,
            'study_hours_per_day' => $validated['study_hours_per_day'],
            'subjects' => $subjects,
            'weak_subjects' => $weakSubjects,
            'goal' => $validated['goal'],
            'status' => 'processing',
            'plan_data' => ['message' => 'Generating your personalized study plan...'],
        ]);

        try {
            // Generate study plan using AI
            $aiResponse = $this->aiService->generateStudyPlan([
                'title' => $validated['title'],
                'exam_date' => $validated['exam_date'] ?? null,
                'total_days' => $totalDays ?? 30,
                'study_hours_per_day' => $validated['study_hours_per_day'],
                'subjects' => $subjects,
                'weak_subjects' => $weakSubjects,
                'goal' => $validated['goal'],
            ]);

            if ($aiResponse['success']) {
                $studyPlan->update([
                    'plan_data' => $aiResponse['plan_data'],
                    'status' => 'completed',
                ]);

                return redirect()->route('study-plans.show', $studyPlan)
                    ->with('success', 'Study plan generated successfully! Start following your roadmap.');
            } else {
                $studyPlan->update([
                    'status' => 'failed',
                    'plan_data' => ['error' => $aiResponse['error'] ?? 'Generation failed'],
                ]);

                return redirect()->back()
                    ->with('error', 'Study plan generation failed: ' . ($aiResponse['error'] ?? 'Unknown error'))
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('Study plan generation failed: ' . $e->getMessage());
            
            $studyPlan->update([
                'status' => 'failed',
                'plan_data' => ['error' => 'An unexpected error occurred: ' . $e->getMessage()],
            ]);

            return redirect()->back()
                ->with('error', 'Failed to generate study plan. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display a specific study plan
     */
    public function show(StudyPlan $studyPlan)
    {
        if ($studyPlan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($studyPlan->status !== 'completed') {
            if ($studyPlan->status === 'processing') {
                return redirect()->route('study-plans.index')
                    ->with('info', 'Your study plan is still being generated. Please wait.');
            }
            return redirect()->route('study-plans.index')
                ->with('error', 'This study plan failed to generate. Please try again.');
        }

        return view('study-plans.show', compact('studyPlan'));
    }

    /**
     * Delete a study plan
     */
    public function destroy(StudyPlan $studyPlan)
    {
        if ($studyPlan->user_id !== Auth::id()) {
            abort(403);
        }

        $studyPlan->delete();

        return redirect()->route('study-plans.index')
            ->with('success', 'Study plan deleted successfully.');
    }

    /**
     * Regenerate failed study plan
     */
    public function regenerate(StudyPlan $studyPlan)
    {
        if ($studyPlan->user_id !== Auth::id()) {
            abort(403);
        }

        if ($studyPlan->status !== 'failed') {
            return redirect()->back()->with('error', 'Only failed study plans can be regenerated.');
        }

        $studyPlan->update([
            'status' => 'processing',
            'plan_data' => ['message' => 'Regenerating your study plan...'],
        ]);

        try {
            $aiResponse = $this->aiService->generateStudyPlan([
                'title' => $studyPlan->title,
                'exam_date' => $studyPlan->exam_date ? $studyPlan->exam_date->format('Y-m-d') : null,
                'total_days' => $studyPlan->total_days ?? 30,
                'study_hours_per_day' => $studyPlan->study_hours_per_day,
                'subjects' => $studyPlan->subjects,
                'weak_subjects' => $studyPlan->weak_subjects ?? [],
                'goal' => $studyPlan->goal,
            ]);

            if ($aiResponse['success']) {
                $studyPlan->update([
                    'plan_data' => $aiResponse['plan_data'],
                    'status' => 'completed',
                ]);

                return redirect()->route('study-plans.show', $studyPlan)
                    ->with('success', 'Study plan regenerated successfully!');
            } else {
                $studyPlan->update(['status' => 'failed']);
                return redirect()->back()
                    ->with('error', 'Regeneration failed: ' . ($aiResponse['error'] ?? 'Unknown error'));
            }
        } catch (\Exception $e) {
            $studyPlan->update(['status' => 'failed']);
            return redirect()->back()
                ->with('error', 'Failed to regenerate study plan. Please try again.');
        }
    }
}