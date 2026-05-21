<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Real statistics from database
        $stats = [
            'notes_generated' => $user->notes()->where('status', 'completed')->count(),
            'quizzes_created' => $user->quizzes()->where('status', 'completed')->count(),
            'study_plans' => $user->studyPlans()->where('status', 'completed')->count(),
            'flashcards' => $user->flashcards()->where('status', 'completed')->count(),
            'gpa_score' => $this->calculateGPA($user), // Calculate from quiz scores
        ];
        
        // Real focus stats from Pomodoro
        $focusStats = [
            'today_focus_minutes' => $user->today_focus_minutes,
            'weekly_focus_hours' => $user->weekly_focus_hours,
            'total_sessions' => $user->total_completed_sessions,
            'streak_days' => $this->calculateStreak($user),
        ];
        
        // Real recent activity from all modules
        $recentActivities = $this->getRecentActivities($user);
        
        // Real upcoming tasks (from study plans)
        $upcomingTasks = $this->getUpcomingTasks($user);
        
        // Dynamic AI suggestions based on user's performance
        $aiSuggestions = $this->getAISuggestions($user);
        
        return view('dashboard.index', compact('user', 'stats', 'focusStats', 'recentActivities', 'upcomingTasks', 'aiSuggestions'));
    }
    
    private function calculateGPA($user)
    {
        // Calculate average score from quizzes
        $avgScore = $user->quizzes()
            ->where('status', 'completed')
            ->whereNotNull('score')
            ->avg('score');
        
        if (!$avgScore) return 0;
        
        // Convert percentage to GPA (assuming 4.0 scale)
        $percentage = ($avgScore / 10) * 100; // Convert to percentage
        return round(($percentage / 100) * 4, 1);
    }
    
    private function calculateStreak($user)
    {
        // Get last 30 days of pomodoro sessions
        $sessions = $user->pomodoroSessions()
            ->where('status', 'completed')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->orderBy('created_at', 'asc')
            ->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('Y-m-d');
            });
        
        $streak = 0;
        $currentDate = Carbon::now();
        
        for ($i = 0; $i < 30; $i++) {
            $date = $currentDate->copy()->subDays($i)->format('Y-m-d');
            if (isset($sessions[$date])) {
                $streak++;
            } else {
                break;
            }
        }
        
        return $streak;
    }
    
    private function getRecentActivities($user)
    {
        $activities = [];
        
        // Get recent notes
        $recentNotes = $user->notes()
            ->where('status', 'completed')
            ->latest()
            ->take(3)
            ->get();
        
        foreach ($recentNotes as $note) {
            $activities[] = [
                'type' => 'note',
                'title' => "Created AI notes: " . $note->title,
                'time' => $note->created_at->diffForHumans(),
                'icon' => '📝',
                'color' => 'purple'
            ];
        }
        
        // Get recent quizzes
        $recentQuizzes = $user->quizzes()
            ->where('status', 'completed')
            ->latest()
            ->take(3)
            ->get();
        
        foreach ($recentQuizzes as $quiz) {
            $scoreText = $quiz->score ? "Score: {$quiz->score}/{$quiz->total_questions}" : "Not attempted yet";
            $activities[] = [
                'type' => 'quiz',
                'title' => "Generated quiz: " . $quiz->title . " ({$scoreText})",
                'time' => $quiz->created_at->diffForHumans(),
                'icon' => '❓',
                'color' => 'blue'
            ];
        }
        
        // Get recent pomodoro sessions
        $recentPomodoros = $user->pomodoroSessions()
            ->where('status', 'completed')
            ->latest()
            ->take(3)
            ->get();
        
        foreach ($recentPomodoros as $pomo) {
            $activities[] = [
                'type' => 'pomodoro',
                'title' => "Completed {$pomo->total_focus_minutes} minutes of focused study",
                'time' => $pomo->created_at->diffForHumans(),
                'icon' => '⏱️',
                'color' => 'green'
            ];
        }
        
        // Get recent flashcards
        $recentFlashcards = $user->flashcards()
            ->where('status', 'completed')
            ->latest()
            ->take(2)
            ->get();
        
        foreach ($recentFlashcards as $fc) {
            $activities[] = [
                'type' => 'flashcard',
                'title' => "Studied {$fc->card_count} flashcards - Mastery level {$fc->review_level}/5",
                'time' => $fc->created_at->diffForHumans(),
                'icon' => '🃏',
                'color' => 'yellow'
            ];
        }
        
        // Sort by time and take latest 10
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        
        return array_slice($activities, 0, 10);
    }
    
    private function getUpcomingTasks($user)
    {
        $tasks = [];
        
        // Get study plans with upcoming exam dates
        $studyPlans = $user->studyPlans()
            ->where('status', 'completed')
            ->whereNotNull('exam_date')
            ->where('exam_date', '>=', Carbon::today())
            ->orderBy('exam_date', 'asc')
            ->take(3)
            ->get();
        
        foreach ($studyPlans as $plan) {
            $daysLeft = Carbon::today()->diffInDays($plan->exam_date);
            $progress = $plan->progress_percentage;
            
            $priority = $daysLeft <= 7 ? 'high' : ($daysLeft <= 14 ? 'medium' : 'low');
            
            $tasks[] = [
                'title' => "Exam Preparation: " . $plan->title,
                'due_date' => $plan->exam_date->format('M d, Y') . " ({$daysLeft} days left)",
                'priority' => $priority,
                'progress' => $progress,
                'type' => 'exam'
            ];
        }
        
        // Get flashcards due for review
        $dueFlashcards = $user->flashcards()
            ->where('status', 'completed')
            ->where(function($q) {
                $q->whereNull('next_review_date')
                  ->orWhere('next_review_date', '<=', Carbon::today());
            })
            ->take(3)
            ->get();
        
        foreach ($dueFlashcards as $fc) {
            $tasks[] = [
                'title' => "Review flashcards: " . $fc->title,
                'due_date' => "Due for review today",
                'priority' => 'high',
                'progress' => $fc->review_progress,
                'type' => 'flashcard'
            ];
        }
        
        return array_slice($tasks, 0, 5);
    }
    
    private function getAISuggestions($user)
    {
        $suggestions = [];
        
        // Get weak areas from quiz performance
        $lowScoreQuizzes = $user->quizzes()
            ->where('status', 'completed')
            ->whereNotNull('score')
            ->whereRaw('score < total_questions * 0.7')
            ->latest()
            ->take(2)
            ->get();
        
        foreach ($lowScoreQuizzes as $quiz) {
            $suggestions[] = "Review your quiz on '{$quiz->title}' - your score was {$quiz->score}/{$quiz->total_questions}. Focus on understanding the concepts you missed.";
        }
        
        // Check study consistency
        $todayFocus = $user->today_focus_minutes;
        if ($todayFocus < 60 && $todayFocus > 0) {
            $suggestions[] = "You've studied {$todayFocus} minutes today. Try to reach 60 minutes for optimal focus! 🎯";
        } elseif ($todayFocus == 0) {
            $suggestions[] = "Ready to start your study session? Use the Pomodoro timer to build focus momentum! ⏱️";
        }
        
        // Check flashcards review
        $dueCount = $user->due_flashcards_count;
        if ($dueCount > 0) {
            $suggestions[] = "You have {$dueCount} flashcard sets due for review. Spaced repetition helps with long-term retention! 🃏";
        }
        
        // Default suggestions if none
        if (empty($suggestions)) {
            $suggestions = [
                "Great job maintaining your study streak! Consider challenging yourself with a new quiz. 🎯",
                "Try generating some AI notes for your upcoming exams to stay prepared! 📝",
                "The Pomodoro technique can help boost your productivity. Take regular breaks! ⏱️"
            ];
        }
        
        return array_slice($suggestions, 0, 3);
    }
}