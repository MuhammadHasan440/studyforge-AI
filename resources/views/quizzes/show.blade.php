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
        <a href="{{ route('quizzes.index') }}" class="inline-flex items-center text-gray-600 hover:text-green-600 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Quizzes
        </a>
        
        @if(!$isAttempted && $quiz->status == 'completed')
        <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Delete this quiz?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700 transition font-medium">
                Delete Quiz
            </button>
        </form>
        @endif
    </div>
    
    <!-- Quiz Header -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-2">{{ $quiz->quiz_data['quiz_title'] ?? $quiz->title }}</h1>
                @if($quiz->topic)
                <p class="text-green-600">Topic: {{ $quiz->topic }}</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $quiz->difficulty_badge_attribute }}">
                    {{ ucfirst($quiz->difficulty) }}
                </span>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    {{ $quiz->total_questions }} Questions
                </span>
            </div>
        </div>
        
        @if($isAttempted)
        <div class="mt-6 p-6 bg-gradient-to-r from-green-50 to-purple-50 rounded-xl border border-green-200">
            <div class="text-center">
                <div class="text-5xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-2">{{ $quiz->score }}/{{ $quiz->total_questions }}</div>
                <p class="text-gray-700">Your Score: {{ $quiz->score_percentage }}%</p>
                <div class="w-full bg-gray-200 rounded-full h-2 mt-4">
                    <div class="bg-gradient-to-r from-green-500 to-purple-600 h-2 rounded-full transition-all duration-1000" style="width: {{ $quiz->score_percentage }}%"></div>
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
                <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Question {{ $index + 1 }}</h3>
                        <span class="text-sm text-gray-500">{{ $index + 1 }}/{{ $quiz->total_questions }}</span>
                    </div>
                    <p class="text-gray-700 mb-6">{{ $question['question'] }}</p>
                    <div class="space-y-3">
                        @foreach($question['options'] as $optionIndex => $option)
                        <label class="flex items-start space-x-3 p-3 rounded-lg bg-gray-50 hover:bg-gradient-to-r hover:from-green-50 hover:to-purple-50 transition-all cursor-pointer group border border-gray-200 hover:border-green-300">
                            <input type="radio" name="answers[{{ $index }}]" value="{{ $option }}" required
                                class="mt-1 w-4 h-4 text-green-600 focus:ring-green-500 bg-white border-gray-300">
                            <span class="text-gray-700 group-hover:text-gray-900 transition">{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
                
                <button type="submit" @click.prevent="submitQuiz()" 
                    class="w-full py-4 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all transform hover:scale-[1.02]">
                    Submit Quiz
                </button>
            </div>
        </form>
        @else
        <!-- Results Display -->
        <div class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-900">Review Your Answers</h2>
            @foreach($results as $index => $result)
            <div class="bg-white rounded-2xl shadow-md border {{ $result['is_correct'] ? 'border-green-200' : 'border-red-200' }} p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-full {{ $result['is_correct'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} flex items-center justify-center font-bold">
                            {{ $result['is_correct'] ? '✓' : '✗' }}
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Question {{ $index + 1 }}</h3>
                    </div>
                </div>
                <p class="text-gray-700 mb-4">{{ $result['question'] }}</p>
                <div class="space-y-2 text-sm">
                    <p><span class="text-gray-500">Your answer:</span> <span class="{{ $result['is_correct'] ? 'text-green-700 font-semibold' : 'text-red-700 font-semibold' }}">{{ $result['user_answer'] }}</span></p>
                    @if(!$result['is_correct'])
                    <p><span class="text-gray-500">Correct answer:</span> <span class="text-green-700 font-semibold">{{ $result['correct_answer'] }}</span></p>
                    @endif
                    <p class="mt-3 p-3 bg-gradient-to-r from-green-50 to-purple-50 rounded-lg text-gray-700 border border-green-100"><span class="text-gray-600 font-semibold">Explanation:</span> {{ $result['explanation'] }}</p>
                </div>
            </div>
            @endforeach
            
            <div class="flex gap-4">
                <a href="{{ route('quizzes.create') }}" class="flex-1 text-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
                    Generate Another Quiz
                </a>
                <button onclick="window.print()" class="flex-1 px-6 py-3 bg-gray-100 border border-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition">
                    Print Results
                </button>
            </div>
        </div>
        @endif
    @elseif($quiz->status == 'processing')
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-12 text-center">
        <svg class="w-16 h-16 animate-spin text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Quiz is being generated</h3>
        <p class="text-gray-600">Please wait while AI creates your quiz. This may take a moment.</p>
        <meta http-equiv="refresh" content="3">
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-12 text-center">
        <div class="text-6xl mb-4">⚠️</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Quiz Generation Failed</h3>
        <p class="text-gray-600 mb-6">{{ $quiz->quiz_data['error'] ?? 'An error occurred while generating the quiz.' }}</p>
        <form action="{{ route('quizzes.regenerate', $quiz) }}" method="POST">
            @csrf
            <button type="submit" class="px-6 py-3 bg-yellow-100 text-yellow-700 font-semibold rounded-lg hover:bg-yellow-200 transition">
                Try Again
            </button>
        </form>
    </div>
    @endif
</div>
@endsection