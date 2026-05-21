<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pomodoro_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->integer('work_duration')->default(25); // in minutes
            $table->integer('short_break_duration')->default(5);
            $table->integer('long_break_duration')->default(15);
            $table->integer('completed_cycles')->default(0);
            $table->integer('total_focus_minutes')->default(0);
            $table->enum('status', ['running', 'paused', 'completed', 'abandoned'])->default('running');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'created_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pomodoro_sessions');
    }
};