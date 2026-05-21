<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'year',
        'status',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    // Calculate total credit hours for this semester
    public function getTotalCreditsAttribute()
    {
        return $this->courses()->sum('credit_hours');
    }

    // Calculate GPA for this semester
    public function calculateGPA()
    {
        $courses = $this->courses;
        
        if ($courses->isEmpty()) {
            return 0;
        }
        
        $totalPoints = 0;
        $totalCredits = 0;
        
        foreach ($courses as $course) {
            $totalPoints += $course->grade_points * $course->credit_hours;
            $totalCredits += $course->credit_hours;
        }
        
        if ($totalCredits == 0) {
            return 0;
        }
        
        return round($totalPoints / $totalCredits, 2);
    }

    public function getGPAAttribute()
    {
        return $this->calculateGPA();
    }
}