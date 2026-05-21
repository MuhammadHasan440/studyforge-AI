<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Services\AI\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class QuizController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->middleware('auth');
        $this->aiService = $aiService;
    }

    /**
     * Display list of user's quizzes
     */
    public function index()
    {
        $quizzes = Auth::user()
            ->quizzes()
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('quizzes.index', compact('quizzes'));
    }

    /**
     * Show form to create new quiz
     */
    public function create()
    {
        return view('quizzes.create');
    }

    /**
     * Generate AI quiz
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'topic' => 'nullable|string|max:255',
            'source_text' => 'required|string|min:100|max:10000',
            'difficulty' => 'required|in:easy,medium,hard',
            'number_of_questions' => 'required|in:5,10,15,20',
        ]);

        // Create initial quiz record
        $quiz = Quiz::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'topic' => $validated['topic'] ?? null,
            'source_text' => $validated['source_text'],
            'difficulty' => $validated['difficulty'],
            'total_questions' => (int)$validated['number_of_questions'],
            'status' => 'processing',
            'quiz_data' => ['questions' => []],
        ]);

        try {
            // Generate quiz using AI
            $aiResponse = $this->aiService->generateQuiz([
                'title' => $validated['title'],
                'topic' => $validated['topic'] ?? '',
                'source_text' => $validated['source_text'],
                'difficulty' => $validated['difficulty'],
                'number_of_questions' => (int)$validated['number_of_questions'],
            ]);

            if ($aiResponse['success']) {
                // Ensure questions match requested count
                $generatedQuestions = $aiResponse['quiz_data']['questions'];
                if (count($generatedQuestions) > $validated['number_of_questions']) {
                    $generatedQuestions = array_slice($generatedQuestions, 0, $validated['number_of_questions']);
                }
                
                $quiz->update([
                    'quiz_data' => [
                        'quiz_title' => $aiResponse['quiz_data']['quiz_title'] ?? $validated['title'],
                        'questions' => $generatedQuestions,
                    ],
                    'status' => 'completed',
                ]);

                return redirect()->route('quizzes.show', $quiz)
                    ->with('success', 'Quiz generated successfully! Ready to test your knowledge.');
            } else {
                $quiz->update([
                    'status' => 'failed',
                    'quiz_data' => ['error' => $aiResponse['error'] ?? 'Generation failed'],
                ]);

                return redirect()->back()
                    ->with('error', 'Quiz generation failed: ' . ($aiResponse['error'] ?? 'Unknown error'))
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('Quiz generation failed: ' . $e->getMessage());
            
            $quiz->update([
                'status' => 'failed',
                'quiz_data' => ['error' => 'An unexpected error occurred'],
            ]);

            return redirect()->back()
                ->with('error', 'Failed to generate quiz. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display quiz for taking
     */
    public function show(Quiz $quiz)
    {
        if ($quiz->user_id !== Auth::id()) {
            abort(403);
        }

        if ($quiz->status !== 'completed') {
            if ($quiz->status === 'processing') {
                return redirect()->route('quizzes.index')
                    ->with('info', 'Your quiz is still being generated. Please wait.');
            }
            return redirect()->route('quizzes.index')
                ->with('error', 'This quiz failed to generate. Please try again.');
        }

        return view('quizzes.show', compact('quiz'));
    }

    /**
     * Submit quiz answers and calculate score
     */
    public function submit(Request $request, Quiz $quiz)
    {
        if ($quiz->user_id !== Auth::id()) {
            abort(403);
        }

        if ($quiz->isAttempted()) {
            return redirect()->route('quizzes.show', $quiz)
                ->with('error', 'You have already completed this quiz.');
        }

        $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|string',
        ]);

        $answers = $request->input('answers');
        $questions = $quiz->quiz_data['questions'];
        
        $score = 0;
        $results = [];
        
        foreach ($questions as $index => $question) {
            $userAnswer = $answers[$index] ?? null;
            $isCorrect = $userAnswer === $question['correct_answer'];
            
            if ($isCorrect) {
                $score++;
            }
            
            $results[] = [
                'question' => $question['question'],
                'user_answer' => $userAnswer,
                'correct_answer' => $question['correct_answer'],
                'is_correct' => $isCorrect,
                'explanation' => $question['explanation'],
            ];
        }
        
        $quiz->update([
            'score' => $score,
            'quiz_data' => array_merge($quiz->quiz_data, ['results' => $results]),
        ]);
        
        return redirect()->route('quizzes.show', $quiz)
            ->with('success', "Quiz completed! You scored {$score} out of {$quiz->total_questions}.");
    }

    /**
     * Delete a quiz
     */
    public function destroy(Quiz $quiz)
    {
        if ($quiz->user_id !== Auth::id()) {
            abort(403);
        }

        $quiz->delete();

        return redirect()->route('quizzes.index')
            ->with('success', 'Quiz deleted successfully.');
    }

    /**
     * Regenerate failed quiz
     */
    public function regenerate(Quiz $quiz)
    {
        if ($quiz->user_id !== Auth::id()) {
            abort(403);
        }

        if ($quiz->status !== 'failed') {
            return redirect()->back()->with('error', 'Only failed quizzes can be regenerated.');
        }

        $quiz->update([
            'status' => 'processing',
            'quiz_data' => ['questions' => []],
        ]);

        try {
            $aiResponse = $this->aiService->generateQuiz([
                'title' => $quiz->title,
                'topic' => $quiz->topic ?? '',
                'source_text' => $quiz->source_text,
                'difficulty' => $quiz->difficulty,
                'number_of_questions' => $quiz->total_questions,
            ]);

            if ($aiResponse['success']) {
                $generatedQuestions = $aiResponse['quiz_data']['questions'];
                if (count($generatedQuestions) > $quiz->total_questions) {
                    $generatedQuestions = array_slice($generatedQuestions, 0, $quiz->total_questions);
                }
                
                $quiz->update([
                    'quiz_data' => [
                        'quiz_title' => $aiResponse['quiz_data']['quiz_title'] ?? $quiz->title,
                        'questions' => $generatedQuestions,
                    ],
                    'status' => 'completed',
                    'score' => null, // Reset score
                ]);

                return redirect()->route('quizzes.show', $quiz)
                    ->with('success', 'Quiz regenerated successfully!');
            } else {
                $quiz->update(['status' => 'failed']);
                return redirect()->back()
                    ->with('error', 'Regeneration failed: ' . ($aiResponse['error'] ?? 'Unknown error'));
            }
        } catch (\Exception $e) {
            $quiz->update(['status' => 'failed']);
            return redirect()->back()
                ->with('error', 'Failed to regenerate quiz. Please try again.');
        }
    }
}