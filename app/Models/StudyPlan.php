<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class StudyPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'exam_date',
        'total_days',
        'study_hours_per_day',
        'subjects',
        'weak_subjects',
        'plan_data',
        'goal',
        'status',
    ];

    protected $casts = [
        'subjects' => 'array',
        'weak_subjects' => 'array',
        'plan_data' => 'array',
        'exam_date' => 'date',
        'total_days' => 'integer',
        'study_hours_per_day' => 'integer',
    ];

    protected $dates = [
        'exam_date',
        'created_at',
        'updated_at',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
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

    public function getDaysRemainingAttribute()
    {
        if (!$this->exam_date) return null;
        return Carbon::now()->diffInDays($this->exam_date, false);
    }

    public function getProgressPercentageAttribute()
    {
        if (!$this->exam_date || !$this->total_days) return 0;
        $daysElapsed = $this->total_days - $this->days_remaining;
        if ($daysElapsed <= 0) return 0;
        return round(($daysElapsed / $this->total_days) * 100);
    }

    public function getFormattedPlanAttribute()
    {
        if (is_string($this->plan_data)) {
            return json_decode($this->plan_data, true);
        }
        return $this->plan_data;
    }
}