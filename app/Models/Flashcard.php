<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Flashcard extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'topic',
        'source_text',
        'cards',
        'difficulty',
        'review_level',
        'next_review_date',
        'status',
    ];

    protected $casts = [
        'cards' => 'array',
        'next_review_date' => 'date',
        'review_level' => 'integer',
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

    public function isDueForReview()
    {
        if (!$this->next_review_date) return true;
        return Carbon::today()->gte($this->next_review_date);
    }

    public function getCardCountAttribute()
    {
        return count($this->cards);
    }

    public function getReviewProgressAttribute()
    {
        if ($this->review_level >= 5) return 100;
        return ($this->review_level / 5) * 100;
    }

    public function getDifficultyBadgeAttribute()
    {
        return [
            'easy' => 'bg-green-600/20 text-green-400',
            'medium' => 'bg-yellow-600/20 text-yellow-400',
            'hard' => 'bg-red-600/20 text-red-400',
        ][$this->difficulty] ?? 'bg-gray-600/20 text-gray-400';
    }
}