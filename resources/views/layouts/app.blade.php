<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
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
    
    <style>
        /* Light Theme Overrides */
        :root {
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --accent-green: #22c55e;
            --accent-purple: #8b5cf6;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --border-light: #e2e8f0;
        }
        
        .light {
            --bg-primary: var(--bg-light);
            --text-primary: #1e293b;
            --text-secondary: #475569;
        }
        
        body.light {
            background: linear-gradient(135deg, #f0fdf4 0%, #f3e8ff 100%);
        }
        
        /* Custom scrollbar for light theme */
        .light ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        .light ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        
        .light ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #22c55e, #8b5cf6);
            border-radius: 10px;
        }
        
        .light ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #16a34a, #7c3aed);
        }
        
        /* Glass effect for light theme */
        .glass-light {
            background: rgba(255, 255, 255, 0.85);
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
        
        /* Card styles for light theme */
        .card-light {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .card-light:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }
        
        /* Input focus styles for light theme */
        .light input:focus,
        .light textarea:focus,
        .light select:focus {
            border-color: #22c55e;
            outline: none;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }
        
        /* Animation */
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
        
        /* Hover effects */
        .hover-glow:hover {
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.15);
        }
        
        /* Navbar link styles for light theme */
        .light .nav-link {
            color: #475569;
            transition: color 0.3s ease;
        }
        
        .light .nav-link:hover {
            color: #22c55e;
        }
        
        .light .nav-link.active {
            color: #8b5cf6;
            font-weight: 600;
        }
        
        /* Footer styles for light theme */
        .light footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            color: #475569;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .light .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-green-50 via-white to-purple-50">
    <div class="min-h-screen bg-gradient-to-br from-green-50/50 via-white to-purple-50/50">
        <!-- Navigation -->
        @include('partials.navbar')
        
        <!-- Page Content -->
        <main class="bg-white/50">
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
                theme: localStorage.getItem('theme') || 'light',
                init() {
                    document.documentElement.classList.add(this.theme);
                    document.body.classList.add(this.theme);
                    
                    // Apply light theme specific classes
                    if (this.theme === 'light') {
                        document.body.classList.add('bg-gradient-to-br', 'from-green-50', 'via-white', 'to-purple-50');
                    }
                },
                toggleTheme() {
                    this.theme = this.theme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', this.theme);
                    document.documentElement.classList.toggle('dark', this.theme === 'dark');
                    document.documentElement.classList.toggle('light', this.theme === 'light');
                    document.body.classList.toggle('dark', this.theme === 'dark');
                    document.body.classList.toggle('light', this.theme === 'light');
                    
                    // Update body background for light theme
                    if (this.theme === 'light') {
                        document.body.className = 'font-sans antialiased bg-gradient-to-br from-green-50 via-white to-purple-50';
                    } else {
                        document.body.className = 'font-sans antialiased bg-dark-bg';
                    }
                }
            });
        });
    </script>
</body>
</html>