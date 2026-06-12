<!-- Sidebar - No x-data wrapper here, it should be in the layout -->
<div class="fixed inset-0 flex z-40 md:relative md:z-auto">
    <!-- Mobile sidebar backdrop -->
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/30 backdrop-blur-sm md:hidden" @click="sidebarOpen = false" style="display: none;"></div>
    
    <!-- Sidebar Content -->
    <div x-show="sidebarOpen" x-transition:enter="transition-transform ease-in-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform ease-in-out duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 w-64 bg-white shadow-xl z-50 flex flex-col md:relative md:translate-x-0 sidebar-transition" style="display: none;">
        
      <!-- Logo Area - Sidebar -->
<div class="flex items-center justify-between px-6 py-6 border-b border-gray-200">
    <div class="flex items-center space-x-2">
        <img src="{{ asset('images/logo.png') }}" alt="StudyForge AI Logo" class="w-12 h-12 rounded-lg object-cover">
        <span class="text-xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">StudyForge AI</span>
    </div>
    <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-gray-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>
        
        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="text-sm font-medium">Dashboard</span>
            </a>
            
            <a href="{{ route('notes.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('notes.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="text-sm font-medium">AI Notes Generator</span>
            </a>
            
            <a href="{{ route('quizzes.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('quizzes.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm font-medium">Quiz Generator</span>
            </a>
            
            <!-- Study Planner -->
            <a href="{{ route('study-plans.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('study-plans.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm font-medium">Study Planner</span>
            </a>
            
            <!-- Pomodoro Timer -->
            <a href="{{ route('pomodoro.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('pomodoro.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm font-medium">Pomodoro Timer</span>
            </a>
            
            <!-- Flashcards -->
            <a href="{{ route('flashcards.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('flashcards.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                </svg>
                <span class="text-sm font-medium">Flashcards</span>
            </a>
            
            <!-- GPA Tracker -->
            <a href="{{ route('gpa.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('gpa.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="text-sm font-medium">GPA Tracker</span>
            </a>
            
            <div class="border-t border-gray-200 my-4"></div>
            
            <!-- AI Assistant -->
            <a href="{{ route('assistant.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('assistant.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                <span class="text-sm font-medium">AI Assistant</span>
            </a>
            
            <!-- Settings -->
            <a href="{{ route('settings.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('settings.*') ? 'bg-gradient-to-r from-green-50 to-purple-50 text-green-700 border border-green-200' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }} transition-all duration-300 group">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span class="text-sm font-medium">Settings</span>
            </a>
            
            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-red-600 hover:text-red-700 hover:bg-red-50 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="text-sm font-medium">Logout</span>
                </button>
            </form>
        </nav>
    </div>
    
    <!-- Mobile menu button -->
    <button @click="sidebarOpen = true" class="fixed bottom-6 right-6 md:hidden z-30 p-3 bg-gradient-to-r from-green-500 to-purple-600 rounded-full shadow-lg hover:shadow-xl transition-all">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>
</div>