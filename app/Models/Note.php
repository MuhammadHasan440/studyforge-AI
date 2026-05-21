<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'topic',
        'source_text',
        'generated_notes',
        'tone',
        'word_count',
        'status',
        'ai_model_used',
    ];

    protected $casts = [
        'word_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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

    public function getToneLabelAttribute()
    {
        return [
            'concise' => 'Concise',
            'academic' => 'Academic',
            'detailed' => 'Detailed',
            'exam_focused' => 'Exam Focused',
        ][$this->tone] ?? $this->tone;
    }
}