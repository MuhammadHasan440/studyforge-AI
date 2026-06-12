@extends('layouts.dashboard')

@section('title', 'Add Course - GPA Tracker')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-8">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-6">Add New Course</h1>
        
        <form action="{{ route('gpa.course.store') }}" method="POST" x-data="{
            marks: null,
            grade: null,
            getGradeFromMarks(marks) {
                if (marks >= 90) return 'A+';
                if (marks >= 85) return 'A';
                if (marks >= 80) return 'A-';
                if (marks >= 77) return 'B+';
                if (marks >= 73) return 'B';
                if (marks >= 70) return 'B-';
                if (marks >= 67) return 'C+';
                if (marks >= 63) return 'C';
                if (marks >= 60) return 'C-';
                if (marks >= 50) return 'D';
                return 'F';
            },
            updateGrade() {
                if (this.marks) {
                    this.grade = this.getGradeFromMarks(this.marks);
                }
            }
        }">
            @csrf
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Semester *</label>
                <select name="semester_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    <option value="">Select Semester</option>
                    @foreach($semesters as $semester)
                    <option value="{{ $semester->id }}">{{ $semester->name }} - {{ $semester->year }}</option>
                    @endforeach
                </select>
                @error('semester_id')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Course Name *</label>
                <input type="text" name="course_name" required value="{{ old('course_name') }}"
                    placeholder="e.g., Data Structures, Calculus I"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                @error('course_name')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Course Code *</label>
                    <input type="text" name="course_code" required value="{{ old('course_code') }}"
                        placeholder="e.g., CS201, MATH101"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    @error('course_code')
                        <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Credit Hours *</label>
                    <input type="number" name="credit_hours" required value="{{ old('credit_hours', 3) }}"
                        min="1" max="6" step="1"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    @error('credit_hours')
                        <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Marks (Optional)</label>
                <input type="number" name="marks" x-model="marks" @input="updateGrade()"
                    min="0" max="100"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                <p class="text-gray-500 text-xs mt-1">Enter marks to auto-calculate grade</p>
                @error('marks')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-medium mb-2">Grade</label>
                <select name="grade" x-model="grade" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    <option value="">Select Grade</option>
                    <option value="A+">A+ (4.00)</option>
                    <option value="A">A (4.00)</option>
                    <option value="A-">A- (3.67)</option>
                    <option value="B+">B+ (3.33)</option>
                    <option value="B">B (3.00)</option>
                    <option value="B-">B- (2.67)</option>
                    <option value="C+">C+ (2.33)</option>
                    <option value="C">C (2.00)</option>
                    <option value="D">D (1.00)</option>
                    <option value="F">F (0.00)</option>
                </select>
                @error('grade')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="w-full py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all transform hover:scale-[1.02]">
                Add Course
            </button>
        </form>
    </div>
</div>
@endsection