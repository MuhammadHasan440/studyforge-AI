<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIConversation extends Model
{
    use HasFactory;

    protected $table = 'ai_conversations';  // Explicitly set correct table name

    protected $fillable = [
        'user_id',
        'title',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(AIMessage::class, 'conversation_id')->orderBy('created_at', 'asc');
    }

    // Helper Methods
    public function getLastMessageAttribute()
    {
        return $this->messages()->latest()->first();
    }

    public function getMessageCountAttribute()
    {
        return $this->messages()->count();
    }

    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }
}