<?php

namespace App\Http\Controllers;

use App\Models\AIConversation;
use App\Models\AIMessage;
use App\Services\AI\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AIAssistantController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->middleware('auth');
        $this->aiService = $aiService;
    }

    /**
     * Display AI Assistant dashboard
     */
    public function index()
    {
        $conversations = Auth::user()
            ->aiConversations()
            ->with('messages')
            ->paginate(10);
        
        return view('assistant.index', compact('conversations'));
    }

    /**
     * Show specific conversation
     */
    public function show(AIConversation $conversation)
    {
        if ($conversation->user_id !== Auth::id()) {
            abort(403);
        }

        $messages = $conversation->messages;
        $conversations = Auth::user()->aiConversations()->with('messages')->limit(10)->get();

        return view('assistant.show', compact('conversation', 'messages', 'conversations'));
    }

    /**
     * Chat with AI Assistant
     */
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
            'conversation_id' => 'nullable|exists:ai_conversations,id',
        ]);

        $message = $validated['message'];
        $conversationId = $validated['conversation_id'] ?? null;

        // Create or get conversation
        if (!$conversationId) {
            // Create new conversation with title from first message
            $title = strlen($message) > 50 ? substr($message, 0, 50) . '...' : $message;
            $conversation = AIConversation::create([
                'user_id' => Auth::id(),
                'title' => $title,
            ]);
            $conversationId = $conversation->id;
        } else {
            $conversation = AIConversation::findOrFail($conversationId);
            if ($conversation->user_id !== Auth::id()) {
                return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
            }
        }

        // Save user message
        $userMessage = AIMessage::create([
            'conversation_id' => $conversationId,
            'role' => 'user',
            'message' => $message,
        ]);

        // Get conversation history for context
        $previousMessages = AIMessage::where('conversation_id', $conversationId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'role' => $msg->role,
                    'message' => $msg->message,
                ];
            })
            ->toArray();

        try {
            // Generate AI response
            $aiResponse = $this->aiService->generateAssistantResponse($previousMessages);

            if ($aiResponse['success']) {
                // Save AI response
                $assistantMessage = AIMessage::create([
                    'conversation_id' => $conversationId,
                    'role' => 'assistant',
                    'message' => $aiResponse['message'],
                    'token_usage' => $aiResponse['token_usage'] ?? null,
                ]);

                return response()->json([
                    'success' => true,
                    'conversation_id' => $conversationId,
                    'user_message' => [
                        'id' => $userMessage->id,
                        'message' => $userMessage->message,
                        'created_at' => $userMessage->formatted_date,
                    ],
                    'assistant_message' => [
                        'id' => $assistantMessage->id,
                        'message' => $assistantMessage->message,
                        'created_at' => $assistantMessage->formatted_date,
                    ],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $aiResponse['error'] ?? 'Failed to generate response',
                ]);
            }

        } catch (\Exception $e) {
            Log::error('AI Assistant chat failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate response. Please try again.',
            ]);
        }
    }

    /**
     * Delete conversation
     */
    public function destroy(AIConversation $conversation)
    {
        if ($conversation->user_id !== Auth::id()) {
            abort(403);
        }

        $conversation->delete();

        return redirect()->route('assistant.index')
            ->with('success', 'Conversation deleted successfully.');
    }

    /**
     * Regenerate last response
     */
    public function regenerate(Request $request, AIConversation $conversation)
    {
        if ($conversation->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        // Delete the last assistant message
        $lastMessage = $conversation->messages()->where('role', 'assistant')->latest()->first();
        if ($lastMessage) {
            $lastMessage->delete();
        }

        // Get all previous messages
        $previousMessages = $conversation->messages()
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'role' => $msg->role,
                    'message' => $msg->message,
                ];
            })
            ->toArray();

        try {
            $aiResponse = $this->aiService->generateAssistantResponse($previousMessages);

            if ($aiResponse['success']) {
                $assistantMessage = AIMessage::create([
                    'conversation_id' => $conversation->id,
                    'role' => 'assistant',
                    'message' => $aiResponse['message'],
                    'token_usage' => $aiResponse['token_usage'] ?? null,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => [
                        'id' => $assistantMessage->id,
                        'content' => $assistantMessage->message,
                        'created_at' => $assistantMessage->formatted_date,
                    ],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $aiResponse['error'] ?? 'Failed to regenerate',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to regenerate response.',
            ]);
        }
    }
}