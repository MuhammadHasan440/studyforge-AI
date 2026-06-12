<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Dashboard') - StudyForge AI</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        * {
            border-color: rgba(34, 197, 94, 0.2);
        }
        
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #f3e8ff 100%);
            font-family: 'Inter', sans-serif;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(226, 232, 240, 0.8);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(34, 197, 94, 0.5);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(139, 92, 246, 0.6);
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .animate-pulse-slow {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Glass effect - Light version */
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(34, 197, 94, 0.2);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        /* Gradient text - Green to Purple */
        .gradient-text {
            background: linear-gradient(135deg, #22c55e, #8b5cf6);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        
        /* Custom classes */
        .hover-glow:hover {
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.2);
        }
        
        /* Sidebar transition */
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        
        @media (max-width: 768px) {
            .sidebar-hidden {
                transform: translateX(-100%);
            }
        }
        
        /* Ensure sidebar shows on desktop */
        @media (min-width: 768px) {
            [x-cloak] {
                display: block !important;
            }
        }
        
        /* White card style */
        .card-white {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        /* Button styles */
        .btn-primary {
            background: linear-gradient(135deg, #22c55e, #8b5cf6);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.2);
        }
        
        /* Input focus styles */
        input:focus, textarea:focus, select:focus {
            border-color: #22c55e;
            ring-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden">
    <!-- Main Container with Alpine.js x-data -->
    <div x-data="{ sidebarOpen: false }" x-init="if (window.innerWidth >= 768) sidebarOpen = true" class="flex h-screen overflow-hidden">
        
        <!-- Sidebar Partial -->
        @include('dashboard.partials.sidebar')
        
        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden transition-all duration-300" :class="sidebarOpen ? 'md:ml-0' : 'md:ml-0'">
            
            <!-- Top Navbar -->
            <div class="glass border-b border-green-200/30 px-6 py-4">
                <div class="flex items-center justify-between">
                    <!-- Mobile menu button (visible only on mobile) -->
                    <button @click="sidebarOpen = true" class="md:hidden p-2 text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    <!-- Dynamic Page Heading based on current route -->
                    <div class="flex-1">
                        <h1 class="text-xl font-bold gradient-text">
                            @php
                                $routeName = request()->route()->getName();
                                $heading = 'Dashboard';
                                
                                if (str_contains($routeName, 'notes')) {
                                    $heading = 'AI Notes Generator';
                                } elseif (str_contains($routeName, 'quizzes')) {
                                    $heading = 'AI Quiz Generator';
                                } elseif (str_contains($routeName, 'study-plans')) {
                                    $heading = 'Study Planner';
                                } elseif (str_contains($routeName, 'flashcards')) {
                                    $heading = 'Flashcards';
                                } elseif (str_contains($routeName, 'pomodoro')) {
                                    $heading = 'Pomodoro Timer';
                                } elseif (str_contains($routeName, 'gpa')) {
                                    $heading = 'GPA Tracker';
                                } elseif (str_contains($routeName, 'assistant')) {
                                    $heading = 'AI Assistant';
                                } elseif (str_contains($routeName, 'settings')) {
                                    $heading = 'Settings';
                                }
                            @endphp
                            {{ $heading }}
                        </h1>
                    </div>
                    
                    <!-- Right side - User Profile Dropdown only (No Notifications) -->
                    <div class="flex items-center space-x-4">
                        <!-- Profile Dropdown -->
                        <div x-data="{ dropdownOpen: false }" class="relative">
                            <button @click="dropdownOpen = !dropdownOpen" class="flex items-center space-x-3 focus:outline-none group">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-green-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>
                               
                            </button>
                            
                         
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto p-4 md:p-6 bg-white/50">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>