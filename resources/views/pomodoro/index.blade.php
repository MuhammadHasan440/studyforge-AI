@extends('layouts.dashboard')

@section('title', 'Pomodoro Timer - StudyForge AI')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- Main Timer Section -->
    <div x-data="pomodoroTimer()" x-init="init()" class="space-y-6">
        
        <!-- Timer Card -->
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-8 relative overflow-hidden">
            <!-- Background Glow Effect -->
            <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-purple-600/5"></div>
            <div x-show="isActive" class="absolute inset-0 bg-green-500/5 animate-pulse"></div>
            
            <!-- Mode Badge -->
            <div class="text-center mb-6">
                <span x-show="mode === 'focus'" class="inline-block px-4 py-1 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full text-sm font-semibold">
                    🎯 FOCUS SESSION
                </span>
                <span x-show="mode === 'shortBreak'" class="inline-block px-4 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                    ☕ SHORT BREAK
                </span>
                <span x-show="mode === 'longBreak'" class="inline-block px-4 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">
                    🌿 LONG BREAK
                </span>
            </div>
            
            <!-- Timer Display -->
            <div class="text-center mb-8">
                <div class="relative inline-block">
                    <!-- Progress Ring SVG -->
                    <svg class="w-64 h-64 md:w-80 md:h-80 transform -rotate-90">
                        <circle cx="50%" cy="50%" r="45%" stroke="#e2e8f0" stroke-width="8" fill="none"/>
                        <circle cx="50%" cy="50%" r="45%" stroke="url(#gradient)" stroke-width="8" fill="none" 
                                :stroke-dasharray="circumference" 
                                :stroke-dashoffset="strokeDashOffset"
                                class="transition-all duration-1000"/>
                        <defs>
                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#22c55e"/>
                                <stop offset="100%" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <div class="text-5xl md:text-7xl font-bold text-gray-900 font-mono" x-text="displayTime"></div>
                        <div class="text-gray-500 text-sm mt-2">remaining</div>
                    </div>
                </div>
            </div>
            
            <!-- Session Title -->
            <div class="text-center mb-6">
                <input type="text" x-model="sessionTitle" 
                    placeholder="What are you working on?" 
                    class="text-center bg-transparent text-gray-700 placeholder-gray-400 focus:outline-none text-lg border-b border-gray-200 focus:border-green-500">
            </div>
            
            <!-- Control Buttons -->
            <div class="flex justify-center gap-4 mb-8 flex-wrap">
                <button x-show="!isRunning && !isPaused" @click="startTimer()"
                    class="px-8 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all transform hover:scale-105 font-semibold">
                    ▶ Start
                </button>
                <button x-show="isRunning" @click="pauseTimer()"
                    class="px-8 py-3 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-all transform hover:scale-105 font-semibold">
                    ⏸ Pause
                </button>
                <button x-show="isPaused" @click="resumeTimer()"
                    class="px-8 py-3 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-all transform hover:scale-105 font-semibold">
                    ▶ Resume
                </button>
                <button @click="resetTimer()"
                    class="px-8 py-3 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-all transform hover:scale-105 font-semibold">
                    ⟳ Reset
                </button>
            </div>
            
            <!-- Stats Display -->
            <div class="grid grid-cols-3 gap-4 text-center pt-6 border-t border-gray-200">
                <div>
                    <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent" x-text="cycles"></div>
                    <div class="text-xs text-gray-500">Cycles</div>
                </div>
                <div>
                    <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent" x-text="totalFocusMinutes"></div>
                    <div class="text-xs text-gray-500">Focus Minutes</div>
                </div>
                <div>
                    <div class="text-2xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent" x-text="mode === 'focus' ? workDuration : (mode === 'shortBreak' ? shortBreakDuration : longBreakDuration)"></div>
                    <div class="text-xs text-gray-500">Minutes</div>
                </div>
            </div>
        </div>
        
        <!-- Settings Panel -->
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Timer Settings
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Focus Time</label>
                    <select x-model="workDuration" @change="resetTimer()"
                        class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                        <option value="25">25 minutes</option>
                        <option value="45">45 minutes</option>
                        <option value="60">60 minutes</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Short Break</label>
                    <select x-model="shortBreakDuration" @change="resetTimer()"
                        class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                        <option value="5">5 minutes</option>
                        <option value="10">10 minutes</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Long Break</label>
                    <select x-model="longBreakDuration" @change="resetTimer()"
                        class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all">
                        <option value="15">15 minutes</option>
                        <option value="20">20 minutes</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Analytics Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
                <div class="text-3xl mb-2">📊</div>
                <div class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent" x-text="todayFocusMinutes"></div>
                <div class="text-gray-600 text-sm mt-1">Today's Focus Minutes</div>
            </div>
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
                <div class="text-3xl mb-2">📈</div>
                <div class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent" x-text="weeklyFocusHours"></div>
                <div class="text-gray-600 text-sm mt-1">Weekly Focus Hours</div>
            </div>
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
                <div class="text-3xl mb-2">✅</div>
                <div class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent" x-text="totalCompletedSessions"></div>
                <div class="text-gray-600 text-sm mt-1">Total Sessions</div>
            </div>
        </div>
        
        <!-- Recent Sessions -->
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Sessions</h2>
            <div class="space-y-3">
                <template x-for="session in recentSessions" :key="session.id">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <p class="text-gray-900 font-medium" x-text="session.title || 'Focus Session'"></p>
                            <p class="text-gray-500 text-xs" x-text="session.formatted_date"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-green-600 font-semibold" x-text="session.total_focus_minutes + ' mins'"></p>
                            <p class="text-gray-500 text-xs" x-text="session.completed_cycles + ' cycles'"></p>
                        </div>
                    </div>
                </template>
                <div x-show="recentSessions.length === 0" class="text-center text-gray-500 py-4">
                    No sessions yet. Start your first Pomodoro!
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function pomodoroTimer() {
        return {
            // Timer State
            mode: 'focus', // focus, shortBreak, longBreak
            timeLeft: 25 * 60, // seconds
            timerInterval: null,
            isRunning: false,
            isPaused: false,
            isActive: false,
            
            // Settings
            workDuration: 25,
            shortBreakDuration: 5,
            longBreakDuration: 15,
            
            // Session Tracking
            cycles: 0,
            totalFocusMinutes: 0,
            sessionTitle: '',
            currentSessionId: null,
            currentCycleFocusMinutes: 0,
            
            // Analytics Data
            todayFocusMinutes: {{ $todayFocusMinutes ?? 0 }},
            weeklyFocusHours: {{ $weeklyFocusHours ?? 0 }},
            totalCompletedSessions: {{ $totalSessions ?? 0 }},
            recentSessions: {!! json_encode($recentSessions ?? []) !!},
            
            // UI Helpers
            circumference: 2 * Math.PI * 45, // for progress ring
            notification: null,
            
            init() {
                this.resetTimer();
                this.requestNotificationPermission();
            },
            
            get displayTime() {
                const minutes = Math.floor(this.timeLeft / 60);
                const seconds = this.timeLeft % 60;
                return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            },
            
            get strokeDashOffset() {
                const totalTime = this.getTotalTime();
                const progress = this.timeLeft / totalTime;
                return this.circumference * (1 - progress);
            },
            
            getTotalTime() {
                switch(this.mode) {
                    case 'focus': return this.workDuration * 60;
                    case 'shortBreak': return this.shortBreakDuration * 60;
                    case 'longBreak': return this.longBreakDuration * 60;
                    default: return 25 * 60;
                }
            },
            
            startTimer() {
                if (this.timerInterval) clearInterval(this.timerInterval);
                
                // Create session if starting focus mode
                if (this.mode === 'focus' && !this.currentSessionId) {
                    this.createSession();
                }
                
                this.isRunning = true;
                this.isPaused = false;
                this.isActive = true;
                
                this.timerInterval = setInterval(() => {
                    if (this.timeLeft > 0) {
                        this.timeLeft--;
                        
                        // Track focus minutes
                        if (this.mode === 'focus' && this.isRunning) {
                            this.currentCycleFocusMinutes++;
                        }
                    } else {
                        this.completeTimer();
                    }
                }, 1000);
            },
            
            pauseTimer() {
                if (this.timerInterval) {
                    clearInterval(this.timerInterval);
                    this.timerInterval = null;
                }
                this.isRunning = false;
                this.isPaused = true;
                this.isActive = false;
            },
            
            resumeTimer() {
                this.startTimer();
            },
            
            resetTimer() {
                this.pauseTimer();
                this.timeLeft = this.getTotalTime();
                this.isRunning = false;
                this.isPaused = false;
                this.isActive = false;
                
                // Reset session tracking if resetting during focus
                if (this.mode === 'focus') {
                    this.currentSessionId = null;
                    this.currentCycleFocusMinutes = 0;
                }
            },
            
            completeTimer() {
                this.pauseTimer();
                
                if (this.mode === 'focus') {
                    // Complete focus session
                    this.totalFocusMinutes += this.currentCycleFocusMinutes;
                    this.cycles++;
                    
                    // Save session to database
                    this.saveSession();
                    
                    // Play notification sound
                    this.playNotificationSound();
                    
                    // Show notification
                    this.showNotification('Focus session completed! Time for a break! 🎉');
                    
                    // Switch to break
                    if (this.cycles % 4 === 0) {
                        this.mode = 'longBreak';
                        this.timeLeft = this.longBreakDuration * 60;
                        this.showNotification('Long break time! 🌿');
                    } else {
                        this.mode = 'shortBreak';
                        this.timeLeft = this.shortBreakDuration * 60;
                        this.showNotification('Short break time! ☕');
                    }
                } else {
                    // Break completed, switch back to focus
                    this.mode = 'focus';
                    this.timeLeft = this.workDuration * 60;
                    this.showNotification('Break over! Ready to focus? 🎯');
                    
                    // Reset session tracking for new focus session
                    this.currentSessionId = null;
                    this.currentCycleFocusMinutes = 0;
                }
                
                this.isRunning = false;
                this.isActive = false;
                
                // Update analytics display
                this.todayFocusMinutes = this.totalFocusMinutes;
            },
            
            async createSession() {
                try {
                    const response = await fetch('{{ route("pomodoro.start") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            title: this.sessionTitle || 'Focus Session',
                            work_duration: this.workDuration,
                            short_break_duration: this.shortBreakDuration,
                            long_break_duration: this.longBreakDuration,
                        })
                    });
                    
                    const data = await response.json();
                    if (data.success) {
                        this.currentSessionId = data.session.id;
                    }
                } catch (error) {
                    console.error('Error creating session:', error);
                }
            },
            
            async saveSession() {
                if (!this.currentSessionId) return;
                
                try {
                    const response = await fetch('{{ route("pomodoro.complete") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            session_id: this.currentSessionId,
                            total_focus_minutes: this.currentCycleFocusMinutes,
                            completed_cycles: this.cycles
                        })
                    });
                    
                    const data = await response.json();
                    if (data.success) {
                        // Refresh recent sessions
                        this.loadRecentSessions();
                    }
                } catch (error) {
                    console.error('Error saving session:', error);
                }
            },
            
            async loadRecentSessions() {
                try {
                    const response = await fetch('{{ route("pomodoro.analytics") }}');
                    const data = await response.json();
                    if (data.success) {
                        this.todayFocusMinutes = data.today_focus_minutes;
                        this.weeklyFocusHours = data.weekly_focus_hours;
                        this.totalCompletedSessions = data.total_sessions;
                        // Update recent sessions from analytics
                        this.recentSessions = data.recent_sessions || this.recentSessions;
                    }
                } catch (error) {
                    console.error('Error loading analytics:', error);
                }
            },
            
            requestNotificationPermission() {
                if ('Notification' in window) {
                    Notification.requestPermission();
                }
            },
            
            showNotification(message) {
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('StudyForge AI - Pomodoro Timer', {
                        body: message,
                        icon: '/favicon.ico',
                        silent: false
                    });
                }
            },
            
            playNotificationSound() {
                // Simple beep sound using Web Audio API
                try {
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    oscillator.frequency.value = 880;
                    gainNode.gain.value = 0.3;
                    
                    oscillator.start();
                    setTimeout(() => {
                        oscillator.stop();
                        audioContext.close();
                    }, 500);
                } catch(e) {
                    console.log('Audio not supported');
                }
            }
        }
    }
</script>

<style>
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>
@endsection