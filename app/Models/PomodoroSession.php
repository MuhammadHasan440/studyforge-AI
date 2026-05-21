<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PomodoroSession extends Model
{
    use HasFactory;

    protected $table = 'pomodoro_sessions';

    protected $fillable = [
        'user_id',
        'title',
        'work_duration',
        'short_break_duration',
        'long_break_duration',
        'completed_cycles',
        'total_focus_minutes',
        'status',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        'work_duration' => 'integer',
        'short_break_duration' => 'integer',
        'long_break_duration' => 'integer',
        'completed_cycles' => 'integer',
        'total_focus_minutes' => 'integer',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function isRunning()
    {
        return $this->status === 'running';
    }

    public function isPaused()
    {
        return $this->status === 'paused';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function getFocusHoursAttribute()
    {
        return round($this->total_focus_minutes / 60, 1);
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }
}