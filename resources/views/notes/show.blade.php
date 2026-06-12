@extends('layouts.dashboard')

@section('title', $note->title . ' - StudyForge AI')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('notes.index') }}" class="inline-flex items-center text-gray-600 hover:text-green-600 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Notes
        </a>
        
        <form action="{{ route('notes.destroy', $note) }}" method="POST" onsubmit="return confirm('Delete this note permanently?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700 transition font-medium">
                Delete Note
            </button>
        </form>
    </div>
    
    <!-- Note Header -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-2">{{ $note->title }}</h1>
                @if($note->topic)
                <p class="text-green-600">Topic: {{ $note->topic }}</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full text-sm font-medium">
                    {{ $note->getToneLabelAttribute() }}
                </span>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    {{ $note->word_count }} words
                </span>
            </div>
        </div>
        
        <div class="flex flex-wrap gap-4 text-sm text-gray-600 border-t border-gray-200 pt-4">
            <div class="flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span>Generated: {{ $note->created_at->format('F d, Y \a\t h:i A') }}</span>
            </div>
            @if($note->ai_model_used)
            <div class="flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                <span>AI Model: {{ $note->ai_model_used }}</span>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Generated Notes Content -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            Generated Study Notes
        </h2>
        
        <div class="prose prose-gray max-w-none">
            @php
                $content = $note->generated_notes;

                // Headings
                $content = preg_replace(
                    '/## (.*?)\n/',
                    '<h2 class="text-2xl font-bold text-green-600 mt-8 mb-4">$1</h2>',
                    $content
                );

                $content = preg_replace(
                    '/### (.*?)\n/',
                    '<h3 class="text-xl font-semibold text-purple-600 mt-6 mb-3">$1</h3>',
                    $content
                );

                // Bold text
                $content = preg_replace(
                    '/\*\*(.*?)\*\*/',
                    '<strong class="text-gray-900">$1</strong>',
                    $content
                );

                // List items
                $content = preg_replace(
                    '/\* (.*?)\n/',
                    '<li class="text-gray-700 ml-4 mb-2">• $1</li>',
                    $content
                );

                // Remaining normal text
                $content = preg_replace(
                    '/^(?!<h2|<h3|<li)(.+)$/m',
                    '<p class="text-gray-700 leading-relaxed mb-4">$1</p>',
                    $content
                );
            @endphp

            {!! $content !!}
        </div>
    </div>
    
    <!-- Original Source (Collapsible) -->
    <div x-data="{ showSource: false }" class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <button @click="showSource = !showSource" class="flex items-center justify-between w-full">
            <h3 class="text-lg font-semibold text-gray-900">Original Source Material</h3>
            <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{'rotate-180': showSource}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
        <div x-show="showSource" x-collapse class="mt-4">
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <p class="text-gray-600 text-sm whitespace-pre-wrap">{{ $note->source_text }}</p>
            </div>
        </div>
    </div>
    
    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-4">
        <button onclick="window.print()" class="flex-1 px-6 py-3 bg-gray-100 border border-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition">
            📄 Print / Save as PDF
        </button>
        <a href="{{ route('notes.create') }}" class="flex-1 text-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
            ✨ Generate Another Note
        </a>
    </div>
</div>
@endsection