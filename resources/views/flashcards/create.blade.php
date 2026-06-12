@extends('layouts.dashboard')

@section('title', 'Generate Flashcards - StudyForge AI')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">Generate AI Flashcards</h1>
        <p class="text-gray-600 mt-1">Create smart flashcards with spaced repetition</p>
    </div>
    
    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8">
        <form action="{{ route('flashcards.store') }}" method="POST" id="flashcardForm">
            @csrf
            
            <!-- Title -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Flashcard Set Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    placeholder="e.g., JavaScript Fundamentals, World War II Facts"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                @error('title')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Topic -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Topic (Optional)</label>
                <input type="text" name="topic" value="{{ old('topic') }}" 
                    placeholder="e.g., Web Development, Biology, History"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                @error('topic')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Source Text -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Study Material *</label>
                <textarea name="source_text" rows="10" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all font-mono text-sm"
                    placeholder="Paste your notes, textbook content, or any study material here... (minimum 100 characters)"></textarea>
                <p class="text-gray-500 text-xs mt-1">Minimum 100 characters recommended for quality flashcards</p>
                @error('source_text')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Difficulty -->
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-medium mb-2">Difficulty Level *</label>
                <select name="difficulty" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                    <option value="easy">Easy - Basic definitions and facts</option>
                    <option value="medium" selected>Medium - Understanding and application</option>
                    <option value="hard">Hard - Analysis and connections</option>
                </select>
                @error('difficulty')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Submit Button -->
            <button type="submit" id="submitBtn"
                class="w-full py-4 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg transition-all transform hover:scale-[1.02] hover:shadow-lg">
                <span id="btnText">Generate AI Flashcards</span>
                <span id="btnSpinner" style="display: none;" class="inline-flex items-center">
                    <svg class="w-5 h-5 animate-spin mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Creating your flashcards...
                </span>
            </button>
            
            <!-- Info Box -->
            <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-purple-50 rounded-lg border border-green-200">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm text-gray-700">
                        <p class="font-semibold text-green-700 mb-1">What you'll get:</p>
                        <ul class="space-y-1">
                            <li>✓ 10-15 high-quality flashcards</li>
                            <li>✓ Question/Answer format for effective memorization</li>
                            <li>✓ Spaced repetition system for long-term retention</li>
                            <li>✓ Adaptive difficulty based on your performance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('flashcardForm').addEventListener('submit', function() {
        document.getElementById('btnText').style.display = 'none';
        document.getElementById('btnSpinner').style.display = 'inline-flex';
        document.getElementById('submitBtn').disabled = true;
    });
</script>
@endsection