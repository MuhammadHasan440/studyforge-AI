@extends('layouts.dashboard')

@section('title', 'Generate AI Notes - StudyForge AI')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">Generate AI Study Notes</h1>
        <p class="text-gray-600 mt-1">Transform your study material into structured notes</p>
    </div>
    
    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8">
        <form action="{{ route('notes.store') }}" method="POST" x-data="{ 
            loading: false,
            wordCount: 500,
            sourceTextLength: 0,
            isSourceValid: false
        }" @submit="loading = true">
            @csrf
            
            <!-- Title -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Note Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                @error('title')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Topic -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Topic (Optional)</label>
                <input type="text" name="topic" value="{{ old('topic') }}" placeholder="e.g., Machine Learning, World War II, Organic Chemistry"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                @error('topic')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Source Text -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-medium mb-2">Study Material / Source Text *</label>
                <textarea name="source_text" rows="8" required
                    x-model="sourceTextLength"
                    @input="isSourceValid = $event.target.value.length >= 50"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all"
                    placeholder="Paste your lecture notes, textbook content, or any study material here... (minimum 50 characters)"></textarea>
                <div class="flex justify-between mt-2">
                    <p class="text-gray-500 text-xs">Minimum 50 characters</p>
                    <p class="text-gray-500 text-xs" x-text="sourceTextLength + ' characters'"></p>
                </div>
                @error('source_text')
                    <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Tone -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Study Tone *</label>
                    <select name="tone" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                        <option value="concise">Concise - Get key points quickly</option>
                        <option value="academic">Academic - Formal and comprehensive</option>
                        <option value="detailed">Detailed - In-depth explanations</option>
                        <option value="exam_focused">Exam Focused - Test preparation style</option>
                    </select>
                    @error('tone')
                        <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Word Count -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Word Count *</label>
                    <select name="word_count" x-model="wordCount" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                        <option value="250">Short (250 words) - Quick overview</option>
                        <option value="500">Medium (500 words) - Standard notes</option>
                        <option value="1000">Long (1000 words) - Comprehensive study guide</option>
                    </select>
                    @error('word_count')
                        <p class="mt-2 text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" 
                :disabled="loading || !isSourceValid"
                class="w-full py-4 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg transition-all transform hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg">
                <div x-show="!loading" class="flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Generate AI Notes</span>
                </div>
                <div x-show="loading" class="flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>Generating with AI...</span>
                </div>
            </button>
            
            <!-- Info Box -->
            <div class="mt-6 p-4 bg-gradient-to-r from-green-50 to-purple-50 rounded-lg border border-green-200">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm text-gray-700">
                        <p class="font-semibold text-green-700 mb-1">AI Features:</p>
                        <ul class="space-y-1">
                            <li>✓ Creates structured notes with headings and bullet points</li>
                            <li>✓ Includes key concepts, definitions, and examples</li>
                            <li>✓ Generates review questions for self-assessment</li>
                            <li>✓ Optimized for student learning and retention</li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection