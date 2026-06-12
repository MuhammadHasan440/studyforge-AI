@extends('layouts.dashboard')

@section('title', $studyPlan->title . ' - StudyForge AI')

@section('content')
@php
    $planData = $studyPlan->formatted_plan;
    $dailySchedule = $planData['daily_schedule'] ?? [];
    $weeklySummary = $planData['weekly_summary'] ?? [];
    $examStrategy = $planData['exam_strategy'] ?? [];
    $tips = $planData['tips'] ?? [];
@endphp

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('study-plans.index') }}" class="inline-flex items-center text-gray-600 hover:text-green-600 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Study Plans
        </a>
        
        <form action="{{ route('study-plans.destroy', $studyPlan) }}" method="POST" onsubmit="return confirm('Delete this study plan?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700 transition font-medium">
                Delete Plan
            </button>
        </form>
    </div>
    
    <!-- Plan Header -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 md:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-2">{{ $planData['plan_title'] ?? $studyPlan->title }}</h1>
                <p class="text-gray-600">{{ $studyPlan->goal }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full text-sm font-medium">
                    {{ $studyPlan->study_hours_per_day }} hrs/day
                </span>
                @if($studyPlan->exam_date)
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    {{ $studyPlan->days_remaining }} days remaining
                </span>
                @endif
            </div>
        </div>
        
        <!-- Subjects Tags -->
        <div class="flex flex-wrap gap-2 mt-4">
            @foreach($studyPlan->subjects as $subject)
            <span class="text-xs px-3 py-1 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full font-medium">{{ $subject }}</span>
            @endforeach
        </div>
    </div>
    
    <!-- Overview -->
    @if(isset($planData['overview']))
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-3 flex items-center">
            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Overview
        </h2>
        <p class="text-gray-700 leading-relaxed">{{ $planData['overview'] }}</p>
    </div>
    @endif
    
    <!-- Daily Schedule -->
    <div class="space-y-4">
        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
            <svg class="w-7 h-7 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Daily Schedule
        </h2>
        
        <div class="space-y-4">
            @foreach($dailySchedule as $day)
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Day {{ $day['day'] }}</h3>
                    @if(isset($day['date']))
                    <span class="text-sm text-gray-500">{{ $day['date'] }}</span>
                    @endif
                </div>
                <div class="space-y-3">
                    @foreach($day['tasks'] as $task)
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-200">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <span class="text-green-600 font-semibold text-sm">{{ $task['subject'] }}</span>
                                <h4 class="text-gray-900 font-medium mt-1">{{ $task['topic'] }}</h4>
                            </div>
                            <div class="flex gap-2">
                                <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded-full font-medium">{{ $task['duration'] }}</span>
                                <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full font-medium">{{ ucfirst($task['type']) }}</span>
                            </div>
                        </div>
                        @if(isset($task['priority']))
                        <div class="mt-2">
                            <span class="text-xs px-2 py-1 
                                @if($task['priority'] == 'high') bg-red-100 text-red-700
                                @elseif($task['priority'] == 'medium') bg-yellow-100 text-yellow-700
                                @else bg-green-100 text-green-700 @endif rounded-full font-medium">
                                {{ ucfirst($task['priority']) }} priority
                            </span>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Weekly Summary -->
    @if(!empty($weeklySummary))
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            Weekly Strategy
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($weeklySummary as $key => $summary)
            @if(!is_array($summary) && $key != 'strategy')
            <div class="p-4 bg-gradient-to-r from-green-50 to-purple-50 rounded-lg border border-green-200">
                <h4 class="text-green-700 font-semibold mb-2">{{ ucfirst(str_replace('_', ' ', $key)) }}</h4>
                <p class="text-gray-700 text-sm">{{ $summary }}</p>
            </div>
            @endif
            @endforeach
        </div>
        @if(isset($weeklySummary['strategy']))
        <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <h4 class="text-blue-700 font-semibold mb-2">Overall Strategy</h4>
            <p class="text-gray-700 text-sm">{{ $weeklySummary['strategy'] }}</p>
        </div>
        @endif
    </div>
    @endif
    
    <!-- Exam Strategy -->
    @if(!empty($examStrategy))
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
            </svg>
            Exam Strategy
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($examStrategy as $key => $value)
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <h4 class="text-green-700 font-semibold mb-2">{{ ucfirst(str_replace('_', ' ', $key)) }}</h4>
                <p class="text-gray-700 text-sm">{{ $value }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Tips -->
    @if(!empty($tips))
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
            <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
            </svg>
            Study Tips
        </h2>
        <ul class="space-y-2">
            @foreach($tips as $tip)
            <li class="flex items-start space-x-2 text-gray-700">
                <span class="text-green-600 mt-1">💡</span>
                <span>{{ $tip }}</span>
            </li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <!-- Print Button -->
    <div class="flex justify-end">
        <button onclick="window.print()" class="px-6 py-3 bg-gray-100 border border-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition">
            📄 Print Study Plan
        </button>
    </div>
</div>
@endsection