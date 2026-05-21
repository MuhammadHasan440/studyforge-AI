<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->date('exam_date')->nullable();
            $table->integer('total_days')->nullable();
            $table->integer('study_hours_per_day')->default(4);
            $table->json('subjects');
            $table->json('weak_subjects')->nullable();
            $table->longText('plan_data');
            $table->text('goal')->nullable();
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing');
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'created_at']);
            $table->index('status');
            $table->index('exam_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_plans');
    }
};