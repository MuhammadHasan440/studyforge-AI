<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'StudyForge AI'))</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional Styles -->
    @stack('styles')
</head>
<body class="font-sans antialiased bg-dark-bg">
    <div class="min-h-screen bg-gradient-to-br from-dark-bg via-navy/30 to-dark-navy">
        <!-- Navigation -->
        @include('partials.navbar')
        
        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
        
        <!-- Footer -->
        @include('partials.footer')
    </div>
    
    <!-- Additional Scripts -->
    @stack('scripts')
    
    <!-- Alpine.js Data -->
    <script>
        document.addEventListener('alpine:init', () => {
            // Global Alpine stores
            Alpine.store('app', {
                theme: localStorage.getItem('theme') || 'dark',
                init() {
                    document.documentElement.classList.add(this.theme);
                },
                toggleTheme() {
                    this.theme = this.theme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', this.theme);
                    document.documentElement.classList.toggle('dark', this.theme === 'dark');
                    document.documentElement.classList.toggle('light', this.theme === 'light');
                }
            });
        });
    </script>
</body>
</html>