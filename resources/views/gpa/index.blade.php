@extends('layouts.dashboard')

@section('title', 'GPA Tracker - StudyForge AI')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">GPA Tracker</h1>
            <p class="text-gray-600 mt-1">Track your academic progress across semesters</p>
        </div>
        <a href="{{ route('gpa.semester.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Semester
        </a>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-100 to-purple-100 flex items-center justify-center">
                    <span class="text-2xl">🎯</span>
                </div>
                <span class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ number_format($stats['cgpa'], 2) }}</span>
            </div>
            <h3 class="text-gray-600 text-sm">Current CGPA</h3>
        </div>
        
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-100 to-purple-100 flex items-center justify-center">
                    <span class="text-2xl">📚</span>
                </div>
                <span class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['total_credits'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm">Total Credits</h3>
        </div>
        
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-100 to-purple-100 flex items-center justify-center">
                    <span class="text-2xl">📖</span>
                </div>
                <span class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['total_courses'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm">Courses Completed</h3>
        </div>
        
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-100 to-purple-100 flex items-center justify-center">
                    <span class="text-2xl">📅</span>
                </div>
                <span class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['semester_count'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm">Semesters</h3>
        </div>
    </div>
    
    <!-- Active Semester Card -->
    @if($activeSemester)
    <div class="bg-gradient-to-r from-green-50 to-purple-50 rounded-2xl shadow-md border border-green-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Active Semester</h2>
                <p class="text-green-600 font-medium">{{ $activeSemester->name }} - {{ $activeSemester->year }}</p>
            </div>
            <a href="{{ route('gpa.show', $activeSemester) }}" class="px-4 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-md transition font-medium">
                Continue →
            </a>
        </div>
    </div>
    @endif
    
    <!-- Semesters List -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">All Semesters</h2>
        
        @if($semesters->count() > 0)
        <div class="space-y-4">
            @foreach($semesters as $semester)
            <div class="p-4 rounded-lg bg-gray-50 border border-gray-200 hover:border-green-300 transition-all">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h3 class="text-gray-900 font-semibold">{{ $semester->name }}</h3>
                        <p class="text-gray-500 text-sm">Year: {{ $semester->year }}</p>
                        <p class="text-gray-600 text-sm">Courses: {{ $semester->courses->count() }} | GPA: <span class="font-semibold text-green-600">{{ number_format($semester->gpa, 2) }}</span></p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('gpa.show', $semester) }}" class="px-4 py-2 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-lg hover:from-green-200 hover:to-purple-200 transition text-sm font-medium">
                            View Details
                        </a>
                        <form action="{{ route('gpa.semester.destroy', $semester) }}" method="POST" onsubmit="return confirm('Delete this semester and all its courses?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition text-sm font-medium">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-500">
            <p>No semesters yet. Create your first semester to start tracking your GPA!</p>
        </div>
        @endif
    </div>
    
    <!-- Quick Action -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('gpa.semester.create') }}" class="px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
                + New Semester
            </a>
            <a href="{{ route('gpa.course.create') }}" class="px-6 py-3 bg-gray-100 border border-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition">
                + Add Course
            </a>
        </div>
    </div>
</div>
@endsection