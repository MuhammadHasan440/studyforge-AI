@extends('layouts.dashboard')

@section('title', $quiz->title . ' - StudyForge AI')

@section('content')
@php
    $isAttempted = $quiz->isAttempted();
    $results = $quiz->quiz_data['results'] ?? null;
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('quizzes.index') }}" class="inline-flex items-center text-gray-400 hover:text-white transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Quizzes
        </a>
        
        @if(!$isAttempted && $quiz->status == 'completed')
        <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Delete this quiz?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-400 hover:text-red-300 transition">
                Delete Quiz
            </button>
        </form>
        @endif
    </div>
    
    <!-- Quiz Header -->
    <div class="glass rounded-2xl p-6 md:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold gradient-text mb-2">{{ $quiz->quiz_data['quiz_title'] ?? $quiz->title }}</h1>
                @if($quiz->topic)
                <p class="text-purple-400">Topic: {{ $quiz->topic }}</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 rounded-full text-sm {{ $quiz->difficulty_badge_attribute }}">
                    {{ ucfirst($quiz->difficulty) }}
                </span>
                <span class="px-3 py-1 bg-blue-600/20 text-blue-400 rounded-full text-sm">
                    {{ $quiz->total_questions }} Questions
                </span>
            </div>
        </div>
        
        @if($isAttempted)
        <div class="mt-6 p-6 bg-gradient-to-r from-purple-600/20 to-blue-500/20 rounded-xl border border-purple-500/30">
            <div class="text-center">
                <div class="text-5xl font-bold gradient-text mb-2">{{ $quiz->score }}/{{ $quiz->total_questions }}</div>
                <p class="text-gray-300">Your Score: {{ $quiz->score_percentage }}%</p>
                <div class="w-full bg-dark-navy rounded-full h-2 mt-4">
                    <div class="bg-gradient-to-r from-purple-600 to-blue-500 h-2 rounded-full transition-all duration-1000" style="width: {{ $quiz->score_percentage }}%"></div>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    @if($quiz->status == 'completed')
        @if(!$isAttempted)
        <!-- Quiz Form -->
        <form action="{{ route('quizzes.submit', $quiz) }}" method="POST" x-data="{ 
            confirmed: false,
            submitQuiz() {
                if(confirm('Are you sure you want to submit your answers?')) {
                    this.confirmed = true;
                    this.$el.submit();
                }
            }
        }">
            @csrf
            <div class="space-y-6">
                @foreach($quiz->quiz_data['questions'] as $index => $question)
                <div class="glass rounded-2xl p-6">
                    <div class="flex items-start justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">Question {{ $index + 1 }}</h3>
                        <span class="text-sm text-gray-500">{{ $index + 1 }}/{{ $quiz->total_questions }}</span>
                    </div>
                    <p class="text-gray-200 mb-6">{{ $question['question'] }}</p>
                    <div class="space-y-3">
                        @foreach($question['options'] as $optionIndex => $option)
                        <label class="flex items-start space-x-3 p-3 rounded-lg bg-dark-navy/30 hover:bg-purple-600/10 transition-all cursor-pointer group">
                            <input type="radio" name="answers[{{ $index }}]" value="{{ $option }}" required
                                class="mt-1 w-4 h-4 text-purple-600 focus:ring-purple-500 bg-dark-navy border-purple-glow/30">
                            <span class="text-gray-300 group-hover:text-white transition">{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
                
              <button type="submit" class="w-full py-4 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:shadow-glow-md transition-all transform hover:scale-105">
    Submit Quiz
</button>
            </div>
        </form>
        @else
        <!-- Results Display -->
        <div class="space-y-6">
            <h2 class="text-2xl font-bold text-white">Review Your Answers</h2>
            @foreach($results as $index => $result)
            <div class="glass rounded-2xl p-6 {{ $result['is_correct'] ? 'border-green-500/30' : 'border-red-500/30' }}">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full {{ $result['is_correct'] ? 'bg-green-600/20 text-green-400' : 'bg-red-600/20 text-red-400' }} flex items-center justify-center">
                            {{ $result['is_correct'] ? '✓' : '✗' }}
                        </div>
                        <h3 class="text-lg font-semibold text-white">Question {{ $index + 1 }}</h3>
                    </div>
                </div>
                <p class="text-gray-200 mb-4">{{ $result['question'] }}</p>
                <div class="space-y-2 text-sm">
                    <p><span class="text-gray-500">Your answer:</span> <span class="{{ $result['is_correct'] ? 'text-green-400' : 'text-red-400' }}">{{ $result['user_answer'] }}</span></p>
                    @if(!$result['is_correct'])
                    <p><span class="text-gray-500">Correct answer:</span> <span class="text-green-400">{{ $result['correct_answer'] }}</span></p>
                    @endif
                    <p class="mt-3 p-3 bg-purple-600/10 rounded-lg text-white"><span class="text-gray-500">Explanation:</span> {{ $result['explanation'] }}</p>
                </div>
            </div>
            @endforeach
            
            <div class="flex gap-4">
                <a href="{{ route('quizzes.create') }}" class="flex-1 text-center px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-glow-md transition">
                    Generate Another Quiz
                </a>
                <button onclick="window.print()" class="flex-1 px-6 py-3 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition">
                    Print Results
                </button>
            </div>
        </div>
        @endif
    @elseif($quiz->status == 'processing')
    <div class="glass rounded-2xl p-12 text-center">
        <svg class="w-16 h-16 animate-spin text-purple-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        <h3 class="text-xl font-bold text-white mb-2">Quiz is being generated</h3>
        <p class="text-gray-400">Please wait while AI creates your quiz. This may take a moment.</p>
        <meta http-equiv="refresh" content="3">
    </div>
    @else
    <div class="glass rounded-2xl p-12 text-center">
        <div class="text-6xl mb-4">⚠️</div>
        <h3 class="text-xl font-bold text-white mb-2">Quiz Generation Failed</h3>
        <p class="text-gray-400 mb-6">{{ $quiz->quiz_data['error'] ?? 'An error occurred while generating the quiz.' }}</p>
        <form action="{{ route('quizzes.regenerate', $quiz) }}" method="POST">
            @csrf
            <button type="submit" class="px-6 py-3 bg-yellow-600/20 text-yellow-400 rounded-lg hover:bg-yellow-600/30 transition">
                Try Again
            </button>
        </form>
    </div>
    @endif
</div>
@endsection