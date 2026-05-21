<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIMessage extends Model
{
    use HasFactory;

    protected $table = 'ai_messages';  // Explicitly set correct table name

    protected $fillable = [
        'conversation_id',
        'role',
        'message',
        'token_usage',
    ];

    protected $casts = [
        'token_usage' => 'integer',
    ];

    // Relationships
    public function conversation()
    {
        return $this->belongsTo(AIConversation::class);
    }

    // Helper Methods
    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isAssistant()
    {
        return $this->role === 'assistant';
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('h:i A');
    }
}