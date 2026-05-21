@extends('layouts.dashboard')

@section('title', 'GPA Tracker - StudyForge AI')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold gradient-text">GPA Tracker</h1>
            <p class="text-gray-400 mt-1">Track your academic progress across semesters</p>
        </div>
        <a href="{{ route('gpa.semester.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:shadow-glow-md transition-all transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Semester
        </a>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-purple-600/20 flex items-center justify-center">
                    <span class="text-2xl">🎯</span>
                </div>
                <span class="text-3xl font-bold gradient-text">{{ number_format($stats['cgpa'], 2) }}</span>
            </div>
            <h3 class="text-gray-400 text-sm">Current CGPA</h3>
        </div>
        
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-600/20 flex items-center justify-center">
                    <span class="text-2xl">📚</span>
                </div>
                <span class="text-3xl font-bold gradient-text">{{ $stats['total_credits'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm">Total Credits</h3>
        </div>
        
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-green-600/20 flex items-center justify-center">
                    <span class="text-2xl">📖</span>
                </div>
                <span class="text-3xl font-bold gradient-text">{{ $stats['total_courses'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm">Courses Completed</h3>
        </div>
        
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-orange-600/20 flex items-center justify-center">
                    <span class="text-2xl">📅</span>
                </div>
                <span class="text-3xl font-bold gradient-text">{{ $stats['semester_count'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm">Semesters</h3>
        </div>
    </div>
    
    <!-- Active Semester Card -->
    @if($activeSemester)
    <div class="glass rounded-2xl p-6 border border-purple-500/30">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-bold text-white">Active Semester</h2>
                <p class="text-purple-400">{{ $activeSemester->name }} - {{ $activeSemester->year }}</p>
            </div>
            <a href="{{ route('gpa.show', $activeSemester) }}" class="px-4 py-2 bg-purple-600/20 text-purple-400 rounded-lg hover:bg-purple-600/30 transition">
                Continue →
            </a>
        </div>
    </div>
    @endif
    
    <!-- Semesters List -->
    <div class="glass rounded-2xl p-6">
        <h2 class="text-xl font-bold text-white mb-6">All Semesters</h2>
        
        @if($semesters->count() > 0)
        <div class="space-y-4">
            @foreach($semesters as $semester)
            <div class="p-4 rounded-lg bg-dark-navy/50 border border-purple-glow/20 hover:border-purple-glow/50 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-white font-semibold">{{ $semester->name }}</h3>
                        <p class="text-gray-500 text-sm">Year: {{ $semester->year }}</p>
                        <p class="text-gray-500 text-sm">Courses: {{ $semester->courses->count() }} | GPA: {{ number_format($semester->gpa, 2) }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('gpa.show', $semester) }}" class="px-4 py-2 bg-purple-600/20 text-purple-400 rounded-lg hover:bg-purple-600/30 transition text-sm">
                            View Details
                        </a>
                        <form action="{{ route('gpa.semester.destroy', $semester) }}" method="POST" onsubmit="return confirm('Delete this semester and all its courses?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600/30 transition text-sm">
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
    <div class="glass rounded-2xl p-6">
        <h2 class="text-xl font-bold text-white mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('gpa.semester.create') }}" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-glow-md transition">
                + New Semester
            </a>
            <a href="{{ route('gpa.course.create') }}" class="px-6 py-3 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition">
                + Add Course
            </a>
        </div>
    </div>
</div>
@endsection