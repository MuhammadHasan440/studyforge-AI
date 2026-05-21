<nav x-data="{ mobileMenuOpen: false }" class="fixed top-0 left-0 right-0 z-50 bg-navy/80 backdrop-blur-xl border-b border-purple-glow/20">
    <div class="container-custom">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('landing') }}" class="flex items-center space-x-2 group">
                <div class="w-8 h-8 bg-gradient-to-r from-purple-glow to-neon-blue rounded-lg animate-pulse group-hover:animate-none"></div>
                <span class="text-xl font-bold gradient-text">StudyForge AI</span>
            </a>
            
            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('landing') }}#features" class="text-gray-300 hover:text-neon-blue transition-all duration-300 text-sm font-medium">Features</a>
                <a href="{{ route('landing') }}#pricing" class="text-gray-300 hover:text-neon-blue transition-all duration-300 text-sm font-medium">Pricing</a>
                <a href="{{ route('landing') }}#testimonials" class="text-gray-300 hover:text-neon-blue transition-all duration-300 text-sm font-medium">Testimonials</a>
                <a href="{{ route('landing') }}#about" class="text-gray-300 hover:text-neon-blue transition-all duration-300 text-sm font-medium">About</a>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-neon-blue transition-all duration-300 text-sm font-medium">Dashboard</a>
                @endauth
            </div>
            
            <!-- Buttons -->
            <div class="hidden md:flex items-center space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-all duration-300">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium bg-gradient-to-r from-purple-glow to-neon-blue text-white rounded-lg hover:shadow-glow-md transition-all duration-300">
                        Get Started Free
                    </a>
                @endguest
                
                @auth
                    <span class="text-gray-300 text-sm">Welcome, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-all duration-300">
                            Logout
                        </button>
                    </form>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium bg-gradient-to-r from-purple-glow to-neon-blue text-white rounded-lg hover:shadow-glow-md transition-all duration-300">
                        Dashboard
                    </a>
                @endauth
            </div>
            
            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg bg-dark-navy/50 text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;"></path>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" class="md:hidden py-4 space-y-3" style="display: none;">
            <a href="{{ route('landing') }}#features" class="block px-4 py-2 text-gray-300 hover:text-neon-blue hover:bg-dark-navy/50 rounded-lg transition-all">Features</a>
            <a href="{{ route('landing') }}#pricing" class="block px-4 py-2 text-gray-300 hover:text-neon-blue hover:bg-dark-navy/50 rounded-lg transition-all">Pricing</a>
            <a href="{{ route('landing') }}#testimonials" class="block px-4 py-2 text-gray-300 hover:text-neon-blue hover:bg-dark-navy/50 rounded-lg transition-all">Testimonials</a>
            <a href="{{ route('landing') }}#about" class="block px-4 py-2 text-gray-300 hover:text-neon-blue hover:bg-dark-navy/50 rounded-lg transition-all">About</a>
            
            @auth
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-300 hover:text-neon-blue hover:bg-dark-navy/50 rounded-lg transition-all">Dashboard</a>
            @endauth
            
            <div class="pt-4 space-y-3">
                @guest
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-center text-gray-300 hover:text-white transition-all">Login</a>
                    <a href="{{ route('register') }}" class="block px-4 py-2 text-center bg-gradient-to-r from-purple-glow to-neon-blue text-white rounded-lg">Get Started Free</a>
                @endguest
                
                @auth
                    <div class="text-center text-gray-300 text-sm">Welcome, {{ Auth::user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 text-center text-gray-300 hover:text-white">Logout</button>
                    </form>
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-center bg-gradient-to-r from-purple-glow to-neon-blue text-white rounded-lg">Dashboard</a>
                @endauth
            </div>
        </div>
    </div>
</nav>