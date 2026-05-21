<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    protected $table = 'user_settings';

    protected $fillable = [
        'user_id',
        'theme',
        'accent_color',
        'ai_model',
        'default_notes_tone',
        'default_word_count',
        'pomodoro_focus_minutes',
        'pomodoro_short_break',
        'pomodoro_long_break',
        'daily_study_goal',
        'timezone',
        'email_notifications',
        'study_reminders',
        'ai_completion_alerts',
        'quiz_reminders',
        'flashcard_reminders',
        'bio',
    ];

    protected $casts = [
        'email_notifications' => 'boolean',
        'study_reminders' => 'boolean',
        'ai_completion_alerts' => 'boolean',
        'quiz_reminders' => 'boolean',
        'flashcard_reminders' => 'boolean',
        'pomodoro_focus_minutes' => 'integer',
        'pomodoro_short_break' => 'integer',
        'pomodoro_long_break' => 'integer',
        'daily_study_goal' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function getThemeBadgeAttribute()
    {
        return $this->theme === 'dark' ? '🌙 Dark' : '☀️ Light';
    }

    public function getAccentColorClassAttribute()
    {
        $colors = [
            'purple' => 'from-purple-600 to-blue-500',
            'blue' => 'from-blue-600 to-cyan-500',
            'green' => 'from-green-600 to-emerald-500',
            'pink' => 'from-pink-600 to-rose-500',
            'orange' => 'from-orange-600 to-red-500',
        ];
        
        return $colors[$this->accent_color] ?? 'from-purple-600 to-blue-500';
    }
}