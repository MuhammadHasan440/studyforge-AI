<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'StudyForge AI'))</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-dark-bg">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8">
        <!-- Guest Content Container -->
        <div class="w-full max-w-md">
            <!-- Logo / Brand -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold gradient-text animate-glow-pulse">
                    StudyForge AI
                </h1>
                <p class="text-gray-400 mt-2">AI-Powered Student Productivity</p>
            </div>
            
            <!-- Main Content -->
            @yield('content')
        </div>
        
        <!-- Simple Footer for Guest -->
        <footer class="mt-12 text-center text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} StudyForge AI. All rights reserved.</p>
        </footer>
    </div>
    
    @stack('scripts')
</body>
</html>