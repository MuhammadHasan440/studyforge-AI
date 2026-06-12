@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6 animate-fade-in-up">
    <!-- Welcome Card -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-green-500/10 to-purple-500/10 border border-green-500/30 p-6 md:p-8">
        <div class="absolute top-0 right-0 w-64 h-64 bg-green-500/10 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="relative z-10">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">
                Welcome back, {{ $user->name }}! 👋
            </h1>
            <p class="text-gray-600">
                @if($focusStats['today_focus_minutes'] > 0)
                    You've focused {{ $focusStats['today_focus_minutes'] }} minutes today. Great job! 🎉
                @else
                    Ready to achieve your study goals today? 🚀
                @endif
            </p>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Notes Generated -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">📝</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['notes_generated'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Notes Generated</h3>
            <a href="{{ route('notes.index') }}" class="text-gray-700 text-xs hover:text-green-600 transition font-medium">View all →</a>
        </div>
        
        <!-- Quizzes Created -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">❓</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['quizzes_created'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Quizzes Created</h3>
            <a href="{{ route('quizzes.index') }}" class="text-gray-700 text-xs hover:text-green-600 transition font-medium">View all →</a>
        </div>
        
        <!-- Study Plans -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">📅</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['study_plans'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Active Plans</h3>
            <a href="{{ route('study-plans.index') }}" class="text-gray-700 text-xs hover:text-green-600 transition font-medium">View all →</a>
        </div>
        
        <!-- Focus Minutes Today -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">⏱️</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $focusStats['today_focus_minutes'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Focus Minutes Today</h3>
            <a href="{{ route('pomodoro.index') }}" class="text-gray-700 text-xs hover:text-green-600 transition font-medium">Track more →</a>
        </div>
    </div>
    
    <!-- Second Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Flashcards -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">🃏</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $stats['flashcards'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Flashcards</h3>
            <a href="{{ route('flashcards.index') }}" class="text-gray-700 text-xs hover:text-green-600 transition font-medium">View all →</a>
        </div>
        
        <!-- Weekly Focus Hours -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">📊</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $focusStats['weekly_focus_hours'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Weekly Focus Hours</h3>
            <p class="text-gray-700 text-xs">Total sessions: {{ $focusStats['total_sessions'] }}</p>
        </div>
        
        <!-- GPA Display -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">🎯</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ number_format(Auth::user()->cgpa, 2) }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Current CGPA</h3>
            <a href="{{ route('gpa.index') }}" class="text-gray-700 text-xs hover:text-green-600 transition font-medium">View details →</a>
        </div>
        
        <!-- Study Streak -->
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">🔥</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">{{ $focusStats['streak_days'] }}</span>
            </div>
            <h3 class="text-gray-600 text-sm mb-1">Day Streak</h3>
            <p class="text-gray-700 text-xs">Keep going! You're doing great!</p>
        </div>
    </div>
    
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity & Upcoming Tasks -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Recent Activity</h2>
                </div>
                <div class="space-y-4">
                    @forelse($recentActivities as $activity)
                    <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center">
                            <span class="text-xl">{{ $activity['icon'] }}</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-900 text-sm font-medium">{{ $activity['title'] }}</p>
                            <p class="text-gray-500 text-xs">{{ $activity['time'] }}</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                    @empty
                    <div class="text-center text-gray-500 py-8">
                        <p>No recent activity yet. Start by generating some notes or quizzes!</p>
                    </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Upcoming Tasks -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Upcoming Tasks</h2>
                <div class="space-y-4">
                    @forelse($upcomingTasks as $task)
                    <div class="p-4 rounded-lg bg-gray-50 border border-gray-200 hover:border-green-300 transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-gray-900 font-semibold">{{ $task['title'] }}</h3>
                            <span class="text-xs px-2 py-1 rounded-full 
                                @if($task['priority'] == 'high') bg-red-100 text-red-700
                                @elseif($task['priority'] == 'medium') bg-yellow-100 text-yellow-700
                                @else bg-green-100 text-green-700 @endif">
                                {{ ucfirst($task['priority']) }}
                            </span>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">Due: {{ $task['due_date'] }}</p>
                        @if(isset($task['progress']))
                        <div class="relative">
                            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-green-500 to-purple-500 rounded-full transition-all duration-500" style="width: {{ $task['progress'] }}%"></div>
                            </div>
                            <p class="text-gray-500 text-xs mt-1">{{ $task['progress'] }}% complete</p>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center text-gray-500 py-8">
                        <p>No upcoming tasks. Create a study plan or generate flashcards!</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Right Sidebar -->
        <div class="space-y-6">
            <!-- AI Assistant Quick Chat -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center">
                        <span class="text-lg">🤖</span>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">AI Assistant</h2>
                </div>
                <p class="text-gray-600 text-sm mb-3">Need help? Ask me anything about your studies!</p>
                <a href="{{ route('assistant.index') }}" class="w-full px-4 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all text-center block font-medium">
                    Start a Conversation →
                </a>
            </div>
            
            <!-- AI Suggestions Widget -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-r from-green-500/20 to-purple-500/20 flex items-center justify-center">
                        <span class="text-lg">💡</span>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">AI Suggestions</h2>
                </div>
                <div class="space-y-3">
                    @foreach($aiSuggestions as $suggestion)
                    <div class="p-3 rounded-lg bg-gradient-to-r from-green-50 to-purple-50 border border-green-200">
                        <p class="text-gray-700 text-sm">{{ $suggestion }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
                <div class="space-y-3">
                    <a href="{{ route('notes.create') }}" class="w-full px-4 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all transform hover:scale-105 text-center block font-medium">
                        ✨ Generate Notes
                    </a>
                    <a href="{{ route('quizzes.create') }}" class="w-full px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-green-50 hover:to-purple-50 transition-all text-center block font-medium">
                        📝 Create Quiz
                    </a>
                    <a href="{{ route('study-plans.create') }}" class="w-full px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-green-50 hover:to-purple-50 transition-all text-center block font-medium">
                        📅 Create Study Plan
                    </a>
                    <a href="{{ route('flashcards.create') }}" class="w-full px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-green-50 hover:to-purple-50 transition-all text-center block font-medium">
                        🃏 Generate Flashcards
                    </a>
                    <a href="{{ route('pomodoro.index') }}" class="w-full px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg hover:bg-gradient-to-r hover:from-green-50 hover:to-purple-50 transition-all text-center block font-medium">
                        ⏱️ Start Pomodoro
                    </a>
                </div>
            </div>
            
            <!-- Productivity Tip -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 text-center">
                <div class="text-4xl mb-2">💡</div>
                <div class="text-lg font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-2">Productivity Tip</div>
                <p class="text-gray-600 text-sm">
                    {{ $focusStats['today_focus_minutes'] > 0 ? 'Take a 5-minute break every 25 minutes of focused work! 🧘' : 'Start your first Pomodoro session of the day! 🍅' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection