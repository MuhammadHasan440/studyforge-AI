<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon; // Add this import for Carbon date handling

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==================== NOTES RELATIONSHIP ====================
    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function getNotesCountAttribute()
    {
        return $this->notes()->where('status', 'completed')->count();
    }

    // ==================== QUIZZES RELATIONSHIP ====================
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function getQuizzesCountAttribute()
    {
        return $this->quizzes()->where('status', 'completed')->count();
    }

    public function getAverageQuizScoreAttribute()
    {
        return $this->quizzes()
            ->where('status', 'completed')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
    }

    // ==================== STUDY PLANS RELATIONSHIP ====================
    public function studyPlans()
    {
        return $this->hasMany(StudyPlan::class);
    }

    public function getActiveStudyPlansCountAttribute()
    {
        return $this->studyPlans()
            ->where('status', 'completed')
            ->where(function($q) {
                $q->whereNull('exam_date')
                  ->orWhere('exam_date', '>=', now());
            })
            ->count();
    }

    public function getUpcomingExamAttribute()
    {
        $plan = $this->studyPlans()
            ->where('status', 'completed')
            ->whereNotNull('exam_date')
            ->where('exam_date', '>=', now())
            ->orderBy('exam_date', 'asc')
            ->first();
        
        return $plan ? $plan->exam_date : null;
    }

    // ==================== FLASHCARDS RELATIONSHIP ====================
    public function flashcards()
    {
        return $this->hasMany(Flashcard::class);
    }

    public function getFlashcardsCountAttribute()
    {
        return $this->flashcards()->where('status', 'completed')->count();
    }

    public function getDueFlashcardsCountAttribute()
    {
        return $this->flashcards()
            ->where('status', 'completed')
            ->where(function($q) {
                $q->whereNull('next_review_date')
                  ->orWhere('next_review_date', '<=', now());
            })
            ->count();
    }

    // ==================== POMODORO SESSIONS RELATIONSHIP ====================
    public function pomodoroSessions()
    {
        return $this->hasMany(PomodoroSession::class);
    }

    public function getTodayFocusMinutesAttribute()
    {
        return $this->pomodoroSessions()
            ->whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->sum('total_focus_minutes');
    }

    public function getWeeklyFocusHoursAttribute()
    {
        $totalMinutes = $this->pomodoroSessions()
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->where('status', 'completed')
            ->sum('total_focus_minutes');
        
        return round($totalMinutes / 60, 1);
    }

    public function getTotalCompletedSessionsAttribute()
    {
        return $this->pomodoroSessions()
            ->where('status', 'completed')
            ->count();
    }

    // ==================== ADDITIONAL HELPER METHODS ====================
    
    /**
     * Get total focus hours for current month
     */
    public function getMonthlyFocusHoursAttribute()
    {
        $totalMinutes = $this->pomodoroSessions()
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->where('status', 'completed')
            ->sum('total_focus_minutes');
        
        return round($totalMinutes / 60, 1);
    }

    /**
     * Get total study time across all modules
     */
    public function getTotalStudyTimeAttribute()
    {
        $pomodoroMinutes = $this->pomodoroSessions()
            ->where('status', 'completed')
            ->sum('total_focus_minutes');
        
        return round($pomodoroMinutes / 60, 1);
    }

    /**
     * Check if user has been active today
     */
    public function getIsActiveTodayAttribute()
    {
        return $this->pomodoroSessions()
            ->whereDate('created_at', Carbon::today())
            ->exists();
    }

    /**
     * Get dashboard statistics for quick access
     */
    public function getDashboardStatsAttribute()
    {
        return [
            'notes_count' => $this->notes_count,
            'quizzes_count' => $this->quizzes_count,
            'study_plans_count' => $this->active_study_plans_count,
            'flashcards_count' => $this->flashcards_count,
            'today_focus' => $this->today_focus_minutes,
            'weekly_focus' => $this->weekly_focus_hours,
            'total_sessions' => $this->total_completed_sessions,
            'avg_quiz_score' => $this->average_quiz_score,
            'due_flashcards' => $this->due_flashcards_count,
            'streak_days' => $this->calculateStreak(),
        ];
    }

    /**
     * Calculate study streak in days
     */
    public function calculateStreak()
    {
        $sessions = $this->pomodoroSessions()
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
    // Add these relationships
public function semesters()
{
    return $this->hasMany(Semester::class);
}

public function courses()
{
    return $this->hasMany(Course::class);
}

// Calculate overall CGPA
public function calculateCGPA()
{
    $courses = $this->courses()->whereNotNull('grade_points')->get();
    
    if ($courses->isEmpty()) {
        return 0;
    }
    
    $totalPoints = 0;
    $totalCredits = 0;
    
    foreach ($courses as $course) {
        $totalPoints += $course->grade_points * $course->credit_hours;
        $totalCredits += $course->credit_hours;
    }
    
    if ($totalCredits == 0) {
        return 0;
    }
    
    return round($totalPoints / $totalCredits, 2);
}

public function getCGPAttribute()
{
    return $this->calculateCGPA();
}

// Get total credits completed
public function getTotalCompletedCreditsAttribute()
{
    return $this->courses()->sum('credit_hours');
}

// Get total courses completed
public function getTotalCompletedCoursesAttribute()
{
    return $this->courses()->count();
}

// Get active semester
public function getActiveSemesterAttribute()
{
    return $this->semesters()->where('status', 'active')->first();
}
// Add these relationships
public function aiConversations()
{
    return $this->hasMany(AIConversation::class)->orderBy('created_at', 'desc');
}

public function getRecentAIConversationsAttribute()
{
    return $this->aiConversations()->limit(5)->get();
}
// Add this relationship
public function settings()
{
    return $this->hasOne(UserSetting::class);
}

// Helper method to get settings (creates default if not exists)
public function getSettingsAttribute()
{
    return $this->settings()->firstOrCreate([]);
}

// Boot method to auto-create settings for new users
protected static function booted()
{
    static::created(function ($user) {
        $user->settings()->create([]);
    });
}
}