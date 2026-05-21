<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'topic',
        'source_text',
        'quiz_data',
        'difficulty',
        'total_questions',
        'score',
        'status',
    ];

    protected $casts = [
        'quiz_data' => 'array',
        'total_questions' => 'integer',
        'score' => 'integer',
        'created_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ==================== STATUS METHODS ====================
    
    public function isProcessing()
    {
        return $this->status === 'processing';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }

    public function isAttempted()
    {
        return $this->score !== null;
    }

    // ==================== SCORE METHODS ====================
    
    public function getScorePercentageAttribute()
    {
        if (!$this->score) return 0;
        return round(($this->score / $this->total_questions) * 100);
    }

    public function getCorrectAnswersCountAttribute()
    {
        return $this->score ?? 0;
    }

    public function getIncorrectAnswersCountAttribute()
    {
        return $this->total_questions - ($this->score ?? 0);
    }

    public function getFormattedScoreAttribute()
    {
        return "{$this->score}/{$this->total_questions}";
    }

    public function getTotalPointsAttribute()
    {
        return $this->total_questions;
    }

    // ==================== GRADE METHODS ====================
    
    public function getGradeLetterAttribute()
    {
        $percentage = $this->score_percentage;
        
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 85) return 'A';
        if ($percentage >= 80) return 'A-';
        if ($percentage >= 77) return 'B+';
        if ($percentage >= 73) return 'B';
        if ($percentage >= 70) return 'B-';
        if ($percentage >= 67) return 'C+';
        if ($percentage >= 63) return 'C';
        if ($percentage >= 60) return 'C-';
        if ($percentage >= 50) return 'D';
        return 'F';
    }

    public function getGradePointAttribute()
    {
        $grade = $this->grade_letter;
        
        $gradeMap = [
            'A+' => 4.00,
            'A' => 4.00,
            'A-' => 3.67,
            'B+' => 3.33,
            'B' => 3.00,
            'B-' => 2.67,
            'C+' => 2.33,
            'C' => 2.00,
            'C-' => 1.67,
            'D' => 1.00,
            'F' => 0.00,
        ];
        
        return $gradeMap[$grade] ?? 0;
    }

    // ==================== PERFORMANCE METHODS ====================
    
    public function getPerformanceMessageAttribute()
    {
        $percentage = $this->score_percentage;
        
        if ($percentage >= 90) {
            return '🌟 Excellent! Outstanding performance!';
        }
        if ($percentage >= 75) {
            return '🎉 Great job! You know your stuff!';
        }
        if ($percentage >= 60) {
            return '📚 Good effort! Review the explanations to improve.';
        }
        if ($percentage >= 40) {
            return '💪 Keep practicing! Review the material and try again.';
        }
        return '🎯 Need more study. Review the material thoroughly and retake the quiz.';
    }

    public function getPerformanceEmojiAttribute()
    {
        $percentage = $this->score_percentage;
        
        if ($percentage >= 90) return '🏆';
        if ($percentage >= 75) return '🎉';
        if ($percentage >= 60) return '👍';
        if ($percentage >= 40) return '📖';
        return '💪';
    }

    // ==================== UI HELPER METHODS ====================
    
    public function getDifficultyBadgeAttribute()
    {
        return [
            'easy' => 'bg-green-600/20 text-green-400',
            'medium' => 'bg-yellow-600/20 text-yellow-400',
            'hard' => 'bg-red-600/20 text-red-400',
        ][$this->difficulty] ?? 'bg-gray-600/20 text-gray-400';
    }

    public function getScoreBadgeAttribute()
    {
        $percentage = $this->score_percentage;
        
        if ($percentage >= 75) {
            return 'bg-green-600/20 text-green-400';
        }
        if ($percentage >= 50) {
            return 'bg-yellow-600/20 text-yellow-400';
        }
        return 'bg-red-600/20 text-red-400';
    }

    public function getDisplayTitleAttribute()
    {
        return $this->quiz_data['quiz_title'] ?? $this->title;
    }

    // ==================== RESULTS METHODS ====================
    
    public function hasResults()
    {
        return $this->isAttempted() && isset($this->quiz_data['results']);
    }

    public function getResultsAttribute()
    {
        return $this->quiz_data['results'] ?? [];
    }

    public function getQuestionsAttribute()
    {
        return $this->quiz_data['questions'] ?? [];
    }

    // ==================== STATISTICS METHODS ====================
    
    public function getAverageTimePerQuestionAttribute()
    {
        // If you track time spent, you can implement this
        return null;
    }

    public function getStrongestTopicsAttribute()
    {
        if (!$this->hasResults()) return [];
        
        // This would require topic tagging on questions
        return [];
    }

    public function getWeakestTopicsAttribute()
    {
        if (!$this->hasResults()) return [];
        
        // This would require topic tagging on questions
        return [];
    }

    // ==================== DATE METHODS ====================
    
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y h:i A');
    }

    public function getRelativeDateAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}