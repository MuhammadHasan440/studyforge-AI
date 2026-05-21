<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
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
                        'dark-bg': '#0a0a0f',
                        'navy': '#0f172a',
                        'dark-navy': '#0a0f1c',
                        'neon-blue': '#00f3ff',
                        'neon-blue-dark': '#00c4d4',
                        'purple-glow': '#8b5cf6',
                        'purple-glow-dark': '#6d28d9',
                        'glow': '#a855f7',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                        'display': ['Poppins', 'Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'glow-sm': '0 0 10px rgba(139, 92, 246, 0.3)',
                        'glow-md': '0 0 20px rgba(139, 92, 246, 0.4)',
                        'glow-lg': '0 0 30px rgba(139, 92, 246, 0.5)',
                        'glow-xl': '0 0 40px rgba(139, 92, 246, 0.6)',
                        'neon-glow': '0 0 15px rgba(0, 243, 255, 0.5)',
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
            border-color: rgba(0, 243, 255, 0.2);
        }
        
        body {
            background-color: #0a0a0f;
            color: #f3f4f6;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #0a0f1c;
        }
        
        ::-webkit-scrollbar-thumb {
            background: rgba(139, 92, 246, 0.5);
            border-radius: 9999px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #8b5cf6;
        }
        
        ::selection {
            background: rgba(139, 92, 246, 0.3);
            color: white;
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
            background: linear-gradient(135deg, #8b5cf6, #00f3ff, #8b5cf6);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        
        .bg-blur {
            backdrop-filter: blur(12px);
        }
    </style>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-dark-bg overflow-x-hidden">
    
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
        
        // Dark mode toggle functionality
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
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