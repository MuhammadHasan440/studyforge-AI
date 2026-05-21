<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Services\AI\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotesController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->middleware('auth');
        $this->aiService = $aiService;
    }

    /**
     * Display list of user's notes
     */
    public function index()
    {
        $notes = Auth::user()
            ->notes()
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('notes.index', compact('notes'));
    }

    /**
     * Show form to create new note
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Generate AI notes
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'topic' => 'nullable|string|max:255',
            'source_text' => 'required|string|min:50|max:5000',
            'tone' => 'required|in:concise,academic,detailed,exam_focused',
            'word_count' => 'required|in:250,500,1000',
        ]);

        // Create initial note record with processing status
        $note = Note::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'topic' => $validated['topic'] ?? null,
            'source_text' => $validated['source_text'],
            'tone' => $validated['tone'],
            'word_count' => $validated['word_count'],
            'status' => 'processing',
            'generated_notes' => 'Generating your study notes...',
        ]);

        try {
            // Call AI service to generate notes
            $aiResponse = $this->aiService->generateNotes([
                'title' => $validated['title'],
                'topic' => $validated['topic'] ?? '',
                'source_text' => $validated['source_text'],
                'tone' => $validated['tone'],
                'word_count' => (int)$validated['word_count'],
            ]);

            if ($aiResponse['success']) {
                // Update note with generated content
                $note->update([
                    'generated_notes' => $aiResponse['notes'],
                    'status' => 'completed',
                    'ai_model_used' => $aiResponse['model_used'],
                ]);

                return redirect()->route('notes.show', $note)
                    ->with('success', 'AI notes generated successfully!');
            } else {
                // Handle AI generation failure
                $note->update([
                    'status' => 'failed',
                    'generated_notes' => 'Failed to generate notes. Please try again.',
                ]);

                return redirect()->back()
                    ->with('error', 'AI generation failed: ' . ($aiResponse['error'] ?? 'Unknown error'))
                    ->withInput();
            }

        } catch (\Exception $e) {
            Log::error('Note generation failed: ' . $e->getMessage());
            
            $note->update([
                'status' => 'failed',
                'generated_notes' => 'An error occurred while generating notes.',
            ]);

            return redirect()->back()
                ->with('error', 'Failed to generate notes. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display a specific note
     */
    public function show(Note $note)
    {
        // Ensure user owns this note
        if ($note->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this note.');
        }

        return view('notes.show', compact('note'));
    }

    /**
     * Delete a note
     */
    public function destroy(Note $note)
    {
        // Ensure user owns this note
        if ($note->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this note.');
        }

        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Note deleted successfully.');
    }

    /**
     * Regenerate failed note
     */
    public function regenerate(Note $note, Request $request)
    {
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        if ($note->status !== 'failed') {
            return redirect()->back()->with('error', 'Only failed notes can be regenerated.');
        }

        // Reset status to processing
        $note->update([
            'status' => 'processing',
            'generated_notes' => 'Regenerating your study notes...',
        ]);

        try {
            $aiResponse = $this->aiService->generateNotes([
                'title' => $note->title,
                'topic' => $note->topic ?? '',
                'source_text' => $note->source_text,
                'tone' => $note->tone,
                'word_count' => $note->word_count,
            ]);

            if ($aiResponse['success']) {
                $note->update([
                    'generated_notes' => $aiResponse['notes'],
                    'status' => 'completed',
                    'ai_model_used' => $aiResponse['model_used'],
                ]);

                return redirect()->route('notes.show', $note)
                    ->with('success', 'Notes regenerated successfully!');
            } else {
                $note->update([
                    'status' => 'failed',
                ]);

                return redirect()->back()
                    ->with('error', 'Regeneration failed: ' . ($aiResponse['error'] ?? 'Unknown error'));
            }
        } catch (\Exception $e) {
            $note->update(['status' => 'failed']);
            return redirect()->back()
                ->with('error', 'Failed to regenerate notes. Please try again.');
        }
    }
}