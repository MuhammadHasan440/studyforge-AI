<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('semester_id')->constrained()->onDelete('cascade');
            $table->string('course_name');
            $table->string('course_code');
            $table->integer('credit_hours');
            $table->integer('marks')->nullable();
            $table->string('grade')->nullable();
            $table->decimal('grade_points', 3, 2)->default(0);
            $table->timestamps();
            
            $table->index(['user_id', 'semester_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};