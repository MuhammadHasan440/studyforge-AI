@extends('layouts.dashboard')

@section('title', 'My Quizzes - StudyForge AI')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">AI Quizzes</h1>
            <p class="text-gray-600 mt-1">Test your knowledge with AI-generated quizzes</p>
        </div>
        <a href="{{ route('quizzes.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Generate New Quiz
        </a>
    </div>
    
    <!-- Quizzes Grid -->
    @if($quizzes->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($quizzes as $quiz)
        <div class="group bg-white rounded-2xl border border-gray-200 hover:border-green-300 transition-all duration-300 hover:transform hover:scale-105 shadow-md hover:shadow-xl">
            <div class="p-6">
                <!-- Status & Difficulty -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full 
                            @if($quiz->status == 'completed') bg-green-500 animate-pulse
                            @elseif($quiz->status == 'processing') bg-yellow-500 animate-pulse
                            @else bg-red-500 @endif">
                        </div>
                        <span class="text-xs text-gray-600">
                            {{ ucfirst($quiz->status) }}
                        </span>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full font-medium {{ $quiz->difficulty_badge_attribute }}">
                        {{ ucfirst($quiz->difficulty) }}
                    </span>
                </div>
                
                <!-- Title -->
                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $quiz->title }}</h3>
                
                <!-- Topic -->
                @if($quiz->topic)
                <p class="text-sm text-green-600 mb-3">Topic: {{ $quiz->topic }}</p>
                @endif
                
                <!-- Metadata -->
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                    <span>{{ $quiz->created_at->format('M d, Y') }}</span>
                    <span>{{ $quiz->total_questions }} questions</span>
                    @if($quiz->isAttempted())
                    <span class="text-green-600 font-semibold">{{ $quiz->score }}/{{ $quiz->total_questions }}</span>
                    @endif
                </div>
                
                <!-- Actions -->
                <div class="flex items-center space-x-3">
                    @if($quiz->status == 'completed')
                        @if($quiz->isAttempted())
                        <a href="{{ route('quizzes.show', $quiz) }}" class="flex-1 text-center px-3 py-2 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 font-medium rounded-lg hover:from-green-200 hover:to-purple-200 transition">
                            View Results
                        </a>
                        @else
                        <a href="{{ route('quizzes.show', $quiz) }}" class="flex-1 text-center px-3 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
                            Take Quiz
                        </a>
                        @endif
                    @elseif($quiz->status == 'failed')
                    <form action="{{ route('quizzes.regenerate', $quiz) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2 bg-yellow-100 text-yellow-700 font-medium rounded-lg hover:bg-yellow-200 transition">
                            Retry
                        </button>
                    </form>
                    @else
                    <div class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-500 rounded-lg">
                        <svg class="inline w-4 h-4 animate-spin mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Generating...
                    </div>
                    @endif
                    
                    @if($quiz->status != 'processing')
                    <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST" class="inline" onsubmit="return confirm('Delete this quiz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-500 hover:text-red-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $quizzes->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-12 text-center">
        <div class="text-6xl mb-4">❓</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No quizzes yet</h3>
        <p class="text-gray-600 mb-6">Generate your first AI-powered quiz</p>
        <a href="{{ route('quizzes.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
            Create Your First Quiz
        </a>
    </div>
    @endif
</div>
@endsection