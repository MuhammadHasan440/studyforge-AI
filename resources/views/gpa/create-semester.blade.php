@extends('layouts.dashboard')

@section('title', 'Create Semester - GPA Tracker')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="glass rounded-2xl p-8">
        <h1 class="text-3xl font-bold gradient-text mb-6">Create New Semester</h1>
        
        <form action="{{ route('gpa.semester.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">Semester Name *</label>
                <input type="text" name="name" required value="{{ old('name') }}"
                    placeholder="e.g., Fall 2024, Spring 2025"
                    class="w-full px-4 py-3 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-purple focus:outline-none focus:border-purple-500 transition-all">
                @error('name')
                    <p class="mt-2 text-red-400 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-medium mb-2">Year *</label>
                <input type="number" name="year" required value="{{ old('year', date('Y')) }}"
                    min="2000" max="2100"
                    class="w-full px-4 py-3 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-purple focus:outline-none focus:border-purple-500 transition-all">
                @error('year')
                    <p class="mt-2 text-red-400 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-8">
                <label class="block text-gray-300 text-sm font-medium mb-2">Status</label>
                <select name="status" class="w-full px-4 py-3 bg-dark-navy/50 border border-purple-glow/30 rounded-lg text-purple focus:outline-none focus:border-purple-500 transition-all">
                    <option value="active">Active - Current Semester</option>
                    <option value="completed">Completed</option>
                    <option value="planned">Planned</option>
                </select>
                @error('status')
                    <p class="mt-2 text-red-400 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="w-full py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:shadow-glow-md transition-all transform hover:scale-105">
                Create Semester
            </button>
        </form>
    </div>
</div>
@endsection