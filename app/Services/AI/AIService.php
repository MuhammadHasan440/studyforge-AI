<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class AIService
{
    protected $apiKey;
    protected $model;
    protected $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key') ?: env('GROQ_API_KEY');
        $this->model = env('GROQ_MODEL', 'llama-3.3-70b-versatile');

        if (!$this->apiKey) {
            throw new Exception('GROQ_API_KEY is not configured in .env file');
        }
    }

    /**
     * Generate study notes using Groq API
     */
    public function generateNotes(array $data): array
    {
        try {
            $prompt = $this->buildPrompt($data);
            
            $response = Http::timeout(60)
                ->retry(2, 1000)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl, [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert educational tutor and study guide creator. Generate high-quality, well-structured study notes that are accurate, educational, and easy to understand.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => $data['word_count'] * 2,
                    'top_p' => 0.9,
                ]);

            if ($response->successful()) {
                $generatedNotes = $response->json()['choices'][0]['message']['content'];
                
                return [
                    'success' => true,
                    'notes' => $this->formatNotes($generatedNotes),
                    'model_used' => $this->model,
                ];
            }

            $errorMessage = $response->json()['error']['message'] ?? 'Failed to generate notes';
            Log::error('Groq API Error: ' . $errorMessage, ['response' => $response->body()]);
            
            return [
                'success' => false,
                'error' => $errorMessage,
            ];

        } catch (Exception $e) {
            Log::error('AI Service Exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => 'Unable to connect to AI service. Please try again later.',
            ];
        }
    }

    /**
     * Generate Quiz using Groq API
     */
    public function generateQuiz(array $data): array
    {
        try {
            $prompt = $this->buildQuizPrompt($data);
            
            $response = Http::timeout(60)
                ->retry(2, 1000)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl, [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert exam creator and educator. Generate high-quality quiz questions based on the provided study material. You MUST return ONLY valid JSON, no other text, no markdown formatting, no explanations outside the JSON.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 4000,
                    'top_p' => 0.9,
                ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                
                // Clean the response to ensure it's valid JSON
                $content = $this->cleanJsonResponse($content);
                
                $quizData = json_decode($content, true);
                
                if (json_last_error() === JSON_ERROR_NONE && isset($quizData['questions'])) {
                    return [
                        'success' => true,
                        'quiz_data' => $quizData,
                        'model_used' => $this->model,
                    ];
                } else {
                    Log::error('Invalid JSON response from Groq', ['content' => $content]);
                    return [
                        'success' => false,
                        'error' => 'AI returned invalid quiz format. Please try again.',
                    ];
                }
            }

            $errorMessage = $response->json()['error']['message'] ?? 'Failed to generate quiz';
            Log::error('Groq API Error: ' . $errorMessage);
            
            return [
                'success' => false,
                'error' => $errorMessage,
            ];

        } catch (Exception $e) {
            Log::error('Quiz Generation Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Unable to generate quiz. Please try again later.',
            ];
        }
    }

    /**
     * Generate Study Plan using Groq API
     */
    public function generateStudyPlan(array $data): array
    {
        try {
            $prompt = $this->buildStudyPlanPrompt($data);
            
            $response = Http::timeout(90)
                ->retry(2, 1000)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl, [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert academic planner and educational strategist. Create detailed, realistic, and effective study plans. You MUST return ONLY valid JSON, no other text, no markdown formatting.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 5000,
                    'top_p' => 0.9,
                ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                
                // Clean the response to ensure it's valid JSON
                $content = $this->cleanJsonResponse($content);
                
                $planData = json_decode($content, true);
                
                if (json_last_error() === JSON_ERROR_NONE && isset($planData['daily_schedule'])) {
                    return [
                        'success' => true,
                        'plan_data' => $planData,
                        'model_used' => $this->model,
                    ];
                } else {
                    Log::error('Invalid JSON response from Groq for study plan', ['content' => $content]);
                    return [
                        'success' => false,
                        'error' => 'AI returned invalid plan format. Please try again.',
                    ];
                }
            }

            $errorMessage = $response->json()['error']['message'] ?? 'Failed to generate study plan';
            Log::error('Groq API Error for Study Plan: ' . $errorMessage);
            
            return [
                'success' => false,
                'error' => $errorMessage,
            ];

        } catch (Exception $e) {
            Log::error('Study Plan Generation Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Unable to generate study plan. Please try again later.',
            ];
        }
    }

    /**
     * Generate Flashcards using Groq API
     */
    public function generateFlashcards(array $data): array
    {
        try {
            $prompt = $this->buildFlashcardPrompt($data);
            
            $response = Http::timeout(60)
                ->retry(2, 1000)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl, [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert educator and flashcard creator. Create clear, concise, and effective flashcards. You MUST return ONLY valid JSON, no other text, no markdown formatting.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 4000,
                    'top_p' => 0.9,
                ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                
                // Clean the response to ensure it's valid JSON
                $content = $this->cleanJsonResponse($content);
                
                $flashcardData = json_decode($content, true);
                
                if (json_last_error() === JSON_ERROR_NONE && isset($flashcardData['cards'])) {
                    return [
                        'success' => true,
                        'flashcard_data' => $flashcardData,
                        'model_used' => $this->model,
                    ];
                } else {
                    Log::error('Invalid JSON response from Groq for flashcards', ['content' => $content]);
                    return [
                        'success' => false,
                        'error' => 'AI returned invalid flashcard format. Please try again.',
                    ];
                }
            }

            $errorMessage = $response->json()['error']['message'] ?? 'Failed to generate flashcards';
            Log::error('Groq API Error for Flashcards: ' . $errorMessage);
            
            return [
                'success' => false,
                'error' => $errorMessage,
            ];

        } catch (Exception $e) {
            Log::error('Flashcard Generation Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Unable to generate flashcards. Please try again later.',
            ];
        }
    }

    /**
     * Generate AI Assistant response with conversation memory
     */
    public function generateAssistantResponse(array $messages, $systemPrompt = null): array
    {
        try {
            $defaultSystemPrompt = "You are StudyForge AI, an intelligent and helpful assistant for students. You help with:
- Learning and understanding concepts
- Coding explanations and debugging
- Productivity and time management
- Exam preparation strategies
- GPA improvement advice
- Study planning and organization
- Content summarization
- Educational explanations

Be concise, accurate, friendly, and educational. Use examples when helpful. Format responses with markdown for better readability.";

            $systemPrompt = $systemPrompt ?? $defaultSystemPrompt;
            
            // Prepare messages array for API
            $apiMessages = [
                [
                    'role' => 'system',
                    'content' => $systemPrompt
                ]
            ];
            
            // Add conversation history (last 10 messages for context)
            $recentMessages = array_slice($messages, -10);
            foreach ($recentMessages as $msg) {
                $apiMessages[] = [
                    'role' => $msg['role'],
                    'content' => $msg['message']
                ];
            }
            
            $response = Http::timeout(60)
                ->retry(2, 1000)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl, [
                    'model' => $this->model,
                    'messages' => $apiMessages,
                    'temperature' => 0.7,
                    'max_tokens' => 2000,
                    'top_p' => 0.9,
                ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                $usage = $response->json()['usage']['total_tokens'] ?? null;
                
                return [
                    'success' => true,
                    'message' => $content,
                    'token_usage' => $usage,
                    'model_used' => $this->model,
                ];
            }

            $errorMessage = $response->json()['error']['message'] ?? 'Failed to generate response';
            Log::error('AI Assistant API Error: ' . $errorMessage, ['response' => $response->body()]);
            
            return [
                'success' => false,
                'error' => $errorMessage,
            ];

        } catch (Exception $e) {
            Log::error('AI Assistant Exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'success' => false,
                'error' => 'Unable to connect to AI service. Please try again later.',
            ];
        }
    }

    /**
     * Build quiz generation prompt
     */
    private function buildQuizPrompt(array $data): string
    {
        $difficultyGuidelines = [
            'easy' => 'Create basic recall questions testing fundamental concepts.',
            'medium' => 'Create questions requiring understanding and application of concepts.',
            'hard' => 'Create challenging questions requiring analysis, synthesis, and critical thinking.',
        ];

        $prompt = "Generate a quiz based on the following study material:\n\n";
        $prompt .= "Title: " . $data['title'] . "\n";
        
        if (!empty($data['topic'])) {
            $prompt .= "Topic: " . $data['topic'] . "\n";
        }
        
        $prompt .= "Difficulty Level: " . $difficultyGuidelines[$data['difficulty']] . "\n";
        $prompt .= "Number of Questions: " . $data['number_of_questions'] . "\n\n";
        $prompt .= "Study Material:\n" . $data['source_text'] . "\n\n";
        
        $prompt .= "Generate a quiz in the following JSON format ONLY (no other text):\n";
        $prompt .= "{\n";
        $prompt .= "  \"quiz_title\": \"[Create an engaging title based on the topic]\",\n";
        $prompt .= "  \"questions\": [\n";
        $prompt .= "    {\n";
        $prompt .= "      \"question\": \"[Question text]\",\n";
        $prompt .= "      \"options\": [\"Option A\", \"Option B\", \"Option C\", \"Option D\"],\n";
        $prompt .= "      \"correct_answer\": \"[The correct option text exactly as written]\",\n";
        $prompt .= "      \"explanation\": \"[Explain why this answer is correct, include key concept reference]\"\n";
        $prompt .= "    }\n";
        $prompt .= "  ]\n";
        $prompt .= "}\n\n";
        
        $prompt .= "Requirements:\n";
        $prompt .= "1. All questions MUST be based strictly on the provided study material\n";
        $prompt .= "2. Include a mix of question types covering different aspects of the material\n";
        $prompt .= "3. Make distractor options plausible but incorrect\n";
        $prompt .= "4. Provide clear, educational explanations for each correct answer\n";
        $prompt .= "5. Ensure JSON is valid (no trailing commas, proper quotes)\n";
        $prompt .= "6. Return ONLY the JSON object, no markdown formatting, no code blocks\n";
        
        return $prompt;
    }

    /**
     * Build study plan generation prompt
     */
    private function buildStudyPlanPrompt(array $data): string
    {
        $prompt = "Create a comprehensive study plan based on the following information:\n\n";
        $prompt .= "Plan Title: " . $data['title'] . "\n";
        $prompt .= "Goal: " . $data['goal'] . "\n\n";
        
        if (!empty($data['exam_date'])) {
            $prompt .= "Exam Date: " . $data['exam_date'] . "\n";
            $prompt .= "Total Days Available: " . $data['total_days'] . " days\n";
        }
        
        $prompt .= "Available Study Hours Per Day: " . $data['study_hours_per_day'] . " hours\n\n";
        $prompt .= "Subjects to Cover:\n";
        foreach ($data['subjects'] as $subject) {
            $prompt .= "- " . $subject . "\n";
        }
        $prompt .= "\n";
        
        if (!empty($data['weak_subjects'])) {
            $prompt .= "Subjects Needing Extra Attention:\n";
            foreach ($data['weak_subjects'] as $weak) {
                $prompt .= "- " . $weak . "\n";
            }
            $prompt .= "\n";
        }
        
        $prompt .= "Generate a detailed study plan in the following JSON format ONLY:\n";
        $prompt .= "{\n";
        $prompt .= "  \"plan_title\": \"[Engaging title for this study plan]\",\n";
        $prompt .= "  \"overview\": \"[Brief overview of the study strategy and key focus areas]\",\n";
        $prompt .= "  \"daily_schedule\": [\n";
        $prompt .= "    {\n";
        $prompt .= "      \"day\": 1,\n";
        $prompt .= "      \"date\": \"[Date or Day X]\",\n";
        $prompt .= "      \"tasks\": [\n";
        $prompt .= "        {\n";
        $prompt .= "          \"subject\": \"[Subject name]\",\n";
        $prompt .= "          \"topic\": \"[Specific topic to study]\",\n";
        $prompt .= "          \"duration\": \"[Time in hours]\",\n";
        $prompt .= "          \"type\": \"[learning/revision/practice/test]\",\n";
        $prompt .= "          \"priority\": \"[high/medium/low]\"\n";
        $prompt .= "        }\n";
        $prompt .= "      ]\n";
        $prompt .= "    }\n";
        $prompt .= "  ],\n";
        $prompt .= "  \"weekly_summary\": {\n";
        $prompt .= "    \"week1\": \"[Key achievements and focus for week 1]\",\n";
        $prompt .= "    \"week2\": \"[Key achievements and focus for week 2]\",\n";
        $prompt .= "    \"strategy\": \"[Overall weekly study strategy]\"\n";
        $prompt .= "  },\n";
        $prompt .= "  \"exam_strategy\": {\n";
        $prompt .= "    \"revision_phase\": \"[How to revise in final week]\",\n";
        $prompt .= "    \"practice_tests\": \"[Schedule for practice tests]\",\n";
        $prompt .= "    \"weak_areas_focus\": \"[How to address weak subjects]\",\n";
        $prompt .= "    \"final_preparation\": \"[Last day preparation strategy]\"\n";
        $prompt .= "  },\n";
        $prompt .= "  \"tips\": [\n";
        $prompt .= "    \"[Study tip 1]\",\n";
        $prompt .= "    \"[Study tip 2]\"\n";
        $prompt .= "  ]\n";
        $prompt .= "}\n\n";
        
        $prompt .= "CRITICAL REQUIREMENTS:\n";
        $prompt .= "1. Create a realistic schedule with appropriate breaks\n";
        $prompt .= "2. Distribute subjects evenly across available days\n";
        $prompt .= "3. Allocate extra time to weak subjects\n";
        $prompt .= "4. Include revision sessions\n";
        $prompt .= "5. Add practice test days\n";
        $prompt .= "6. Return ONLY valid JSON, no other text\n";
        $prompt .= "7. Generate " . min(30, $data['total_days'] ?? 30) . " days of schedule or less if exam is soon\n";
        
        return $prompt;
    }

    /**
     * Build flashcard generation prompt
     */
    private function buildFlashcardPrompt(array $data): string
    {
        $difficultyGuidelines = [
            'easy' => 'Create basic definition-style flashcards for fundamental concepts.',
            'medium' => 'Create flashcards that test understanding and application of concepts.',
            'hard' => 'Create challenging flashcards testing analysis, connections between topics, and deeper understanding.',
        ];

        $prompt = "Generate flashcards based on the following study material:\n\n";
        $prompt .= "Title: " . $data['title'] . "\n";
        
        if (!empty($data['topic'])) {
            $prompt .= "Topic: " . $data['topic'] . "\n";
        }
        
        $prompt .= "Difficulty Level: " . $difficultyGuidelines[$data['difficulty']] . "\n\n";
        $prompt .= "Study Material:\n" . $data['source_text'] . "\n\n";
        
        $prompt .= "Generate 10-15 flashcards in the following JSON format ONLY:\n";
        $prompt .= "{\n";
        $prompt .= "  \"title\": \"[Engaging title for this flashcard set]\",\n";
        $prompt .= "  \"cards\": [\n";
        $prompt .= "    {\n";
        $prompt .= "      \"front\": \"[Question, term, or concept to recall]\",\n";
        $prompt .= "      \"back\": \"[Clear, concise answer or explanation]\"\n";
        $prompt .= "    }\n";
        $prompt .= "  ]\n";
        $prompt .= "}\n\n";
        
        $prompt .= "Requirements:\n";
        $prompt .= "1. Front should be clear questions or key terms\n";
        $prompt .= "2. Back should be accurate, educational answers\n";
        $prompt .= "3. Cover key concepts, definitions, examples, and relationships\n";
        $prompt .= "4. Make cards progressively more challenging\n";
        $prompt .= "5. Ensure JSON is valid (no trailing commas)\n";
        $prompt .= "6. Return ONLY the JSON object, no markdown, no code blocks\n";
        $prompt .= "7. Generate " . ($data['difficulty'] === 'hard' ? '15' : '10') . " high-quality cards\n";
        
        return $prompt;
    }

    /**
     * Build prompt for notes generation
     */
    private function buildPrompt(array $data): string
    {
        $toneGuidelines = [
            'concise' => 'Create brief, clear, and straight-to-the-point study notes. Focus on key information only.',
            'academic' => 'Create formal, comprehensive, and academically rigorous study notes with proper terminology and citations.',
            'detailed' => 'Create thorough, in-depth study notes with examples, explanations, and comprehensive coverage.',
            'exam_focused' => 'Create exam-oriented study notes highlighting key concepts, common questions, and memorization tips.',
        ];

        $prompt = "Generate professional study notes based on the following:\n\n";
        $prompt .= "Title: " . $data['title'] . "\n";
        
        if (!empty($data['topic'])) {
            $prompt .= "Topic: " . $data['topic'] . "\n";
        }
        
        $prompt .= "Source Material:\n" . $data['source_text'] . "\n\n";
        $prompt .= "Style: " . $toneGuidelines[$data['tone']] . "\n";
        $prompt .= "Target Length: Approximately " . $data['word_count'] . " words\n\n";
        
        $prompt .= "Please structure the notes with:\n";
        $prompt .= "1. A brief overview/summary\n";
        $prompt .= "2. Key concepts and definitions\n";
        $prompt .= "3. Main content organized with clear headings\n";
        $prompt .= "4. Important examples where relevant\n";
        $prompt .= "5. Study tips or key takeaways\n";
        $prompt .= "6. Review questions (3-5) for self-assessment\n\n";
        $prompt .= "Format the notes beautifully with markdown headings (## for main sections, ### for subsections), bullet points, and numbered lists.\n";
        $prompt .= "Make the content educational, accurate, and engaging for students.\n";
        
        return $prompt;
    }

    /**
     * Format notes
     */
    private function formatNotes(string $notes): string
    {
        $notes = trim($notes);
        $notes = preg_replace("/\n{3,}/", "\n\n", $notes);
        return $notes;
    }

    /**
     * Clean JSON response from AI
     */
    private function cleanJsonResponse(string $content): string
    {
        // Remove markdown code blocks if present
        $content = preg_replace('/```json\s*|\s*```/', '', $content);
        $content = preg_replace('/```\s*|\s*```/', '', $content);
        
        // Trim whitespace
        $content = trim($content);
        
        // Fix common JSON issues
        $content = preg_replace('/,\s*}/', '}', $content);
        $content = preg_replace('/,\s*]/', ']', $content);
        
        return $content;
    }

    /**
     * Validate API connection
     */
    public function validateConnection(): bool
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ])
                ->get('https://api.groq.com/openai/v1/models');
            
            return $response->successful();
        } catch (Exception $e) {
            return false;
        }
    }
}