<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('topic')->nullable();
            $table->text('source_text');
            $table->longText('generated_notes');
            $table->enum('tone', ['concise', 'academic', 'detailed', 'exam_focused']);
            $table->integer('word_count')->default(500);
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing');
            $table->string('ai_model_used')->nullable();
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['user_id', 'created_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};