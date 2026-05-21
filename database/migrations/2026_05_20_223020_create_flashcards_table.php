<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flashcards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('topic')->nullable();
            $table->text('source_text');
            $table->json('cards');
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->integer('review_level')->default(0);
            $table->date('next_review_date')->nullable();
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing');
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'created_at']);
            $table->index('status');
            $table->index('next_review_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flashcards');
    }
};