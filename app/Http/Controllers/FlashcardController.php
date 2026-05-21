<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use App\Services\AI\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FlashcardController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->middleware('auth');
        $this->aiService = $aiService;
    }

    /**
     * Display list of user's flashcards
     */
    public function index()
    {
        $flashcards = Auth::user()
            ->flashcards()
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('flashcards.index', compact('flashcards'));
    }

    /**
     * Show form to create new flashcards
     */
    public function create()
    {
        return view('flashcards.create');
    }

    /**
     * Generate AI flashcards
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'topic' => 'nullable|string|max:255',
            'source_text' => 'required|string|min:100|max:10000',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        // Create initial flashcard record
        $flashcard = Flashcard::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'topic' => $validated['topic'] ?? null,
            'source_text' => $validated['source_text'],
            'difficulty' => $validated['difficulty'],
            'status' => 'processing',
            'cards' => [],
        ]);

        try {
            // Generate flashcards using AI
            $aiResponse = $this->aiService->generateFlashcards([
                'title' => $validated['title'],
                'topic' => $validated['topic'] ?? '',
                'source_text' => $validated['source_text'],
                'difficulty' => $validated['difficulty'],
            ]);

            if ($aiResponse['success']) {
                $flashcard->update([
                    'cards' => $aiResponse['flashcard_data']['cards'],
                    'status' => 'completed',
                    'next_review_date' => Carbon::today(),
                ]);

                return redirect()->route('flashcards.show', $flashcard)
                    ->with('success', 'Flashcards generated successfully! Start studying now.');
            } else {
                $flashcard->update([
                    'status' => 'failed',
                    'cards' => ['error' => $aiResponse['error'] ?? 'Generation failed'],
                ]);

                return redirect()->back()
                    ->with('error', 'Flashcard generation failed: ' . ($aiResponse['error'] ?? 'Unknown error'))
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('Flashcard generation failed: ' . $e->getMessage());
            
            $flashcard->update([
                'status' => 'failed',
                'cards' => ['error' => 'An unexpected error occurred'],
            ]);

            return redirect()->back()
                ->with('error', 'Failed to generate flashcards. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display flashcards for studying
     */
    public function show(Flashcard $flashcard)
    {
        if ($flashcard->user_id !== Auth::id()) {
            abort(403);
        }

        if ($flashcard->status !== 'completed') {
            if ($flashcard->status === 'processing') {
                return redirect()->route('flashcards.index')
                    ->with('info', 'Your flashcards are still being generated. Please wait.');
            }
            return redirect()->route('flashcards.index')
                ->with('error', 'These flashcards failed to generate. Please try again.');
        }

        return view('flashcards.show', compact('flashcard'));
    }

    /**
     * Review a flashcard (spaced repetition)
     */
    public function review(Request $request, Flashcard $flashcard)
    {
        if ($flashcard->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'card_index' => 'required|integer',
            'known' => 'required|boolean',
        ]);

        $cardIndex = $request->input('card_index');
        $known = $request->input('known');
        
        // Spaced repetition logic
        if ($known) {
            // Increase review level
            $newLevel = min($flashcard->review_level + 1, 5);
            
            // Calculate next review date based on level
            $daysToAdd = match($newLevel) {
                1 => 1,   // 1 day
                2 => 3,   // 3 days
                3 => 7,   // 1 week
                4 => 15,  // 15 days
                5 => 30,  // 1 month
                default => 0,
            };
            
            $nextReviewDate = Carbon::today()->addDays($daysToAdd);
            
            $flashcard->update([
                'review_level' => $newLevel,
                'next_review_date' => $nextReviewDate,
            ]);
            
            $message = "Great! This card will be reviewed again in " . ($daysToAdd ? "$daysToAdd days" : "the next session");
        } else {
            // Reset level but keep same cards
            $flashcard->update([
                'review_level' => 0,
                'next_review_date' => Carbon::today(),
            ]);
            
            $message = "Keep practicing! This card will be shown again today.";
        }
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'review_level' => $flashcard->review_level,
            'next_review_date' => $flashcard->next_review_date ? $flashcard->next_review_date->format('M d, Y') : null,
        ]);
    }

    /**
     * Delete flashcards
     */
    public function destroy(Flashcard $flashcard)
    {
        if ($flashcard->user_id !== Auth::id()) {
            abort(403);
        }

        $flashcard->delete();

        return redirect()->route('flashcards.index')
            ->with('success', 'Flashcards deleted successfully.');
    }

    /**
     * Regenerate failed flashcards
     */
    public function regenerate(Flashcard $flashcard)
    {
        if ($flashcard->user_id !== Auth::id()) {
            abort(403);
        }

        if ($flashcard->status !== 'failed') {
            return redirect()->back()->with('error', 'Only failed flashcards can be regenerated.');
        }

        $flashcard->update([
            'status' => 'processing',
            'cards' => [],
        ]);

        try {
            $aiResponse = $this->aiService->generateFlashcards([
                'title' => $flashcard->title,
                'topic' => $flashcard->topic ?? '',
                'source_text' => $flashcard->source_text,
                'difficulty' => $flashcard->difficulty,
            ]);

            if ($aiResponse['success']) {
                $flashcard->update([
                    'cards' => $aiResponse['flashcard_data']['cards'],
                    'status' => 'completed',
                    'review_level' => 0,
                    'next_review_date' => Carbon::today(),
                ]);

                return redirect()->route('flashcards.show', $flashcard)
                    ->with('success', 'Flashcards regenerated successfully!');
            } else {
                $flashcard->update(['status' => 'failed']);
                return redirect()->back()
                    ->with('error', 'Regeneration failed: ' . ($aiResponse['error'] ?? 'Unknown error'));
            }
        } catch (\Exception $e) {
            $flashcard->update(['status' => 'failed']);
            return redirect()->back()
                ->with('error', 'Failed to regenerate flashcards. Please try again.');
        }
    }
}