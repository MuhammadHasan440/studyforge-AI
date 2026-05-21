@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6 animate-fade-in-up">
    <!-- Welcome Card -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-purple-600/20 to-blue-500/20 border border-purple-500/30 p-6 md:p-8">
        <div class="absolute top-0 right-0 w-64 h-64 bg-purple-600/20 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="relative z-10">
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-2">
                Welcome back, {{ $user->name }}! 👋
            </h1>
            <p class="text-gray-400">
                @if($focusStats['today_focus_minutes'] > 0)
                    You've focused {{ $focusStats['today_focus_minutes'] }} minutes today. Great job!
                @else
                    Ready to achieve your study goals today?
                @endif
            </p>
        </div>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Add to Right Sidebar section -->

        <!-- Notes Generated -->
        <div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-purple-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">📝</span>
                </div>
                <span class="text-2xl font-bold gradient-text">{{ $stats['notes_generated'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm mb-1">Notes Generated</h3>
            <a href="{{ route('notes.index') }}" class="text-white text-xs hover:text-purple-400 transition">View all →</a>
        </div>
        
        <!-- Quizzes Created -->
        <div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">❓</span>
                </div>
                <span class="text-2xl font-bold gradient-text">{{ $stats['quizzes_created'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm mb-1">Quizzes Created</h3>
            <a href="{{ route('quizzes.index') }}" class="text-white text-xs hover:text-purple-400 transition">View all →</a>
        </div>
        
        <!-- Study Plans -->
        <div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-green-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">📅</span>
                </div>
                <span class="text-2xl font-bold gradient-text">{{ $stats['study_plans'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm mb-1">Active Plans</h3>
            <a href="{{ route('study-plans.index') }}" class="text-white text-xs hover:text-purple-400 transition">View all →</a>
        </div>
        
        <!-- Focus Minutes Today -->
        <div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-cyan-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">⏱️</span>
                </div>
                <span class="text-2xl font-bold gradient-text">{{ $focusStats['today_focus_minutes'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm mb-1">Focus Minutes Today</h3>
            <a href="{{ route('pomodoro.index') }}" class="text-white text-xs hover:text-purple-400 transition">Track more →</a>
        </div>
    </div>
    
    <!-- Second Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Flashcards -->
        <div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-yellow-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">🃏</span>
                </div>
                <span class="text-2xl font-bold gradient-text">{{ $stats['flashcards'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm mb-1">Flashcards</h3>
            <a href="{{ route('flashcards.index') }}" class="text-white text-xs hover:text-purple-400 transition">View all →</a>
        </div>
        
        <!-- Weekly Focus Hours -->
        <div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">📊</span>
                </div>
                <span class="text-2xl font-bold gradient-text">{{ $focusStats['weekly_focus_hours'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm mb-1">Weekly Focus Hours</h3>
            <p class="text-white text-xs">Total sessions: {{ $focusStats['total_sessions'] }}</p>
        </div>
        
      <!-- Add to Stats Grid -->
<div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
    <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 rounded-xl bg-pink-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
            <span class="text-2xl">🎯</span>
        </div>
        <span class="text-2xl font-bold gradient-text">{{ number_format(Auth::user()->cgpa, 2) }}</span>
    </div>
    <h3 class="text-gray-400 text-sm mb-1">Current CGPA</h3>
    <a href="{{ route('gpa.index') }}" class="text-white text-xs hover:text-purple-400 transition">View details →</a>
</div>
        
        <!-- Study Streak -->
        <div class="glass rounded-2xl p-6 hover:shadow-glow-md transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-red-600/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="text-2xl">🔥</span>
                </div>
                <span class="text-2xl font-bold gradient-text">{{ $focusStats['streak_days'] }}</span>
            </div>
            <h3 class="text-gray-400 text-sm mb-1">Day Streak</h3>
            <p class="text-white text-xs">Keep going! You're doing great!</p>
        </div>
        <!-- AI Assistant Quick Chat -->
<div class="glass rounded-2xl p-6">
    <div class="flex items-center space-x-2 mb-4">
        <div class="w-8 h-8 rounded-lg bg-purple-600/20 flex items-center justify-center">
            <span class="text-lg">🤖</span>
        </div>
        <h2 class="text-lg font-bold text-white">AI Assistant</h2>
    </div>
    <p class="text-gray-400 text-sm mb-3">Need help? Ask me anything about your studies!</p>
    <a href="{{ route('assistant.index') }}" class="w-full px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-glow-md transition-all text-center block">
        Start a Conversation →
    </a>
</div>
    </div>
    
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity & Upcoming Tasks -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Recent Activity -->
            <div class="glass rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white">Recent Activity</h2>
                </div>
                <div class="space-y-4">
                    @forelse($recentActivities as $activity)
                    <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-white/5 transition-all duration-300">
                        <div class="w-10 h-10 rounded-lg bg-{{ $activity['color'] }}-600/20 flex items-center justify-center">
                            <span class="text-xl">{{ $activity['icon'] }}</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-white text-sm font-medium">{{ $activity['title'] }}</p>
                            <p class="text-gray-500 text-xs">{{ $activity['time'] }}</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="glass rounded-2xl p-6">
                <h2 class="text-xl font-bold text-white mb-6">Upcoming Tasks</h2>
                <div class="space-y-4">
                    @forelse($upcomingTasks as $task)
                    <div class="p-4 rounded-lg bg-dark-navy/50 border border-purple-glow/20 hover:border-purple-glow/50 transition-all">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-white font-semibold">{{ $task['title'] }}</h3>
                            <span class="text-xs px-2 py-1 rounded-full 
                                @if($task['priority'] == 'high') bg-red-600/20 text-red-400
                                @elseif($task['priority'] == 'medium') bg-yellow-600/20 text-yellow-400
                                @else bg-green-600/20 text-green-400 @endif">
                                {{ ucfirst($task['priority']) }}
                            </span>
                        </div>
                        <p class="text-gray-500 text-sm mb-3">Due: {{ $task['due_date'] }}</p>
                        @if(isset($task['progress']))
                        <div class="relative">
                            <div class="h-2 bg-dark-bg rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-purple-600 to-blue-500 rounded-full transition-all duration-500" style="width: {{ $task['progress'] }}%"></div>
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
            <!-- AI Suggestions Widget -->
            <div class="glass rounded-2xl p-6">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-purple-600/20 flex items-center justify-center">
                        <span class="text-lg">🤖</span>
                    </div>
                    <h2 class="text-lg font-bold text-white">AI Suggestions</h2>
                </div>
                <div class="space-y-3">
                    @foreach($aiSuggestions as $suggestion)
                    <div class="p-3 rounded-lg bg-purple-600/10 border border-purple-500/20">
                        <p class="text-gray-300 text-sm">{{ $suggestion }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="glass rounded-2xl p-6">
                <h2 class="text-lg font-bold text-white mb-4">Quick Actions</h2>
                <div class="space-y-3">
                    <a href="{{ route('notes.create') }}" class="w-full px-4 py-2 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-glow-md transition-all transform hover:scale-105 text-center block">
                        ✨ Generate Notes
                    </a>
                    <a href="{{ route('quizzes.create') }}" class="w-full px-4 py-2 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition-all text-center block">
                        📝 Create Quiz
                    </a>
                    <a href="{{ route('study-plans.create') }}" class="w-full px-4 py-2 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition-all text-center block">
                        📅 Create Study Plan
                    </a>
                    <a href="{{ route('flashcards.create') }}" class="w-full px-4 py-2 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition-all text-center block">
                        🃏 Generate Flashcards
                    </a>
                    <a href="{{ route('pomodoro.index') }}" class="w-full px-4 py-2 bg-dark-navy border border-purple-glow/50 text-white rounded-lg hover:bg-purple-600/20 transition-all text-center block">
                        ⏱️ Start Pomodoro
                    </a>
                </div>
            </div>
            
            <!-- Productivity Tip -->
            <div class="glass rounded-2xl p-6 text-center">
                <div class="text-4xl mb-2">💡</div>
                <div class="text-lg font-bold gradient-text mb-2">Productivity Tip</div>
                <p class="text-gray-400 text-sm">
                    {{ $focusStats['today_focus_minutes'] > 0 ? 'Take a 5-minute break every 25 minutes of focused work!' : 'Start your first Pomodoro session of the day!' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection