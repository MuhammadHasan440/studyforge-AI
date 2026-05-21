<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Appearance Settings
            $table->enum('theme', ['dark', 'light'])->default('dark');
            $table->string('accent_color')->default('purple');
            
            // AI Preferences
            $table->enum('ai_model', ['groq_llama', 'groq_mixtral'])->default('groq_llama');
            $table->enum('default_notes_tone', ['concise', 'academic', 'detailed', 'exam_focused'])->default('concise');
            $table->enum('default_word_count', ['250', '500', '1000'])->default('500');
            
            // Productivity Settings
            $table->integer('pomodoro_focus_minutes')->default(25);
            $table->integer('pomodoro_short_break')->default(5);
            $table->integer('pomodoro_long_break')->default(15);
            $table->integer('daily_study_goal')->default(60); // minutes
            $table->string('timezone')->default('UTC');
            
            // Notification Settings
            $table->boolean('email_notifications')->default(true);
            $table->boolean('study_reminders')->default(true);
            $table->boolean('ai_completion_alerts')->default(true);
            $table->boolean('quiz_reminders')->default(true);
            $table->boolean('flashcard_reminders')->default(true);
            
            // User Info
            $table->text('bio')->nullable();
            
            $table->timestamps();
            
            $table->index(['user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};