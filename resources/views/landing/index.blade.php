<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="StudyForge AI - Your AI Study Operating System. Transform your learning with AI-powered notes, quizzes, and study planning.">
    
    <title>StudyForge AI - AI-Powered Student Productivity Platform</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind CDN Configuration -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'light-bg': '#f8fafc',
                        'white-card': '#ffffff',
                        'soft-green': '#f0fdf4',
                        'soft-purple': '#f3e8ff',
                        'neon-green': '#22c55e',
                        'neon-green-dark': '#16a34a',
                        'purple-glow': '#8b5cf6',
                        'purple-glow-dark': '#7c3aed',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                        'display': ['Poppins', 'Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'glow-sm': '0 0 10px rgba(34, 197, 94, 0.2)',
                        'glow-md': '0 0 20px rgba(139, 92, 246, 0.15)',
                        'glow-lg': '0 0 30px rgba(34, 197, 94, 0.15)',
                        'glow-xl': '0 0 40px rgba(139, 92, 246, 0.2)',
                    },
                    animation: {
                        'glow-pulse': 'glowPulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        glowPulse: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0.7' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                    },
                }
            }
        }
    </script>
    
    <!-- Custom CSS for animations not supported by Tailwind CDN -->
    <style>
        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .animate-gradient {
            background-size: 300% 300%;
            animation: gradient 3s ease infinite;
        }
        
        .bg-300\% {
            background-size: 300%;
        }
        
        * {
            border-color: rgba(34, 197, 94, 0.15);
        }
        
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #f3e8ff 100%);
            color: #1e293b;
        }
        
        /* Custom scrollbar for light theme */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #e2e8f0;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #22c55e, #8b5cf6);
            border-radius: 9999px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #16a34a, #7c3aed);
        }
        
        ::selection {
            background: rgba(139, 92, 246, 0.2);
            color: #1e293b;
        }
        
        .container-custom {
            width: 100%;
            max-width: 1280px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        @media (min-width: 640px) {
            .container-custom {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }
        
        @media (min-width: 1024px) {
            .container-custom {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #22c55e, #8b5cf6, #22c55e);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        
        .bg-blur {
            backdrop-filter: blur(12px);
        }
        
        /* Light theme glass effect */
        .glass-light {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(34, 197, 94, 0.2);
        }
        
        /* Card hover effect */
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }
    </style>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased overflow-x-hidden">
    
    @include('landing.partials.navbar')
    @include('landing.partials.hero')
    @include('landing.partials.features')
    @include('landing.partials.ai-demo')
    @include('landing.partials.statistics')
    @include('landing.partials.testimonials')
    @include('landing.partials.pricing')
    @include('landing.partials.cta')
    @include('landing.partials.footer')
    
    <!-- Smooth scroll behavior -->
    <script>
        
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
        
        // Theme toggle functionality
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        } else {
            document.documentElement.classList.add('light');
            document.documentElement.classList.remove('dark');
        }
        
        // Mobile menu toggle (pure JS version)
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.querySelector('[x-data]') ? null : document.getElementById('mobile-menu-toggle');
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    const mobileMenu = document.getElementById('mobile-menu');
                    if (mobileMenu) {
                        if (mobileMenu.style.display === 'none' || mobileMenu.style.display === '') {
                            mobileMenu.style.display = 'block';
                        } else {
                            mobileMenu.style.display = 'none';
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>