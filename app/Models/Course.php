<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'semester_id',
        'course_name',
        'course_code',
        'credit_hours',
        'marks',
        'grade',
        'grade_points',
    ];

    protected $casts = [
        'credit_hours' => 'integer',
        'marks' => 'integer',
        'grade_points' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    // Grade mapping
    public static function getGradePoints($grade)
    {
        $gradeMap = [
            'A+' => 4.00,
            'A' => 4.00,
            'A-' => 3.67,
            'B+' => 3.33,
            'B' => 3.00,
            'B-' => 2.67,
            'C+' => 2.33,
            'C' => 2.00,
            'D' => 1.00,
            'F' => 0.00,
        ];
        
        return $gradeMap[$grade] ?? 0;
    }

    public static function getGradeFromMarks($marks)
    {
        if ($marks >= 90) return 'A+';
        if ($marks >= 85) return 'A';
        if ($marks >= 80) return 'A-';
        if ($marks >= 77) return 'B+';
        if ($marks >= 73) return 'B';
        if ($marks >= 70) return 'B-';
        if ($marks >= 67) return 'C+';
        if ($marks >= 63) return 'C';
        if ($marks >= 60) return 'C-';
        if ($marks >= 50) return 'D';
        return 'F';
    }

    // Update grade points when grade changes
    public function updateGradePoints()
    {
        $this->grade_points = self::getGradePoints($this->grade);
        $this->saveQuietly();
    }
}