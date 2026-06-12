<nav x-data="{ mobileMenuOpen: false }" class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-b border-gray-200">
    <div class="container-custom">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('landing') }}" class="flex items-center space-x-2 group">
                <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-purple-600 rounded-lg animate-pulse group-hover:animate-none"></div>
                <span class="text-xl font-bold gradient-text">StudyForge AI</span>
            </a>
            
            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('landing') }}#features" class="text-gray-600 hover:text-green-600 transition-all duration-300 text-sm font-medium">Features</a>
                <a href="{{ route('landing') }}#pricing" class="text-gray-600 hover:text-green-600 transition-all duration-300 text-sm font-medium">Pricing</a>
                <a href="{{ route('landing') }}#testimonials" class="text-gray-600 hover:text-green-600 transition-all duration-300 text-sm font-medium">Testimonials</a>
                
                @auth
                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-green-600 transition-all duration-300 text-sm font-medium">Dashboard</a>
                @endauth
            </div>
            
            <!-- Auth Buttons -->
            <div class="hidden md:flex items-center space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-all duration-300">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all duration-300">
                        Get Started Free
                    </a>
                @endguest
                
                @auth
                    <span class="text-gray-600 text-sm">Welcome, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-all duration-300">
                            Logout
                        </button>
                    </form>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all duration-300">
                        Dashboard
                    </a>
                @endauth
            </div>
            
            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg bg-gray-100 text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;"></path>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden py-4 space-y-3" style="display: none;">
            <a href="{{ route('landing') }}#features" class="block px-4 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-lg">Features</a>
            <a href="{{ route('landing') }}#pricing" class="block px-4 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-lg">Pricing</a>
            <a href="{{ route('landing') }}#testimonials" class="block px-4 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-lg">Testimonials</a>
            
            @auth
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-600 hover:text-green-600 hover:bg-gray-50 rounded-lg">Dashboard</a>
            @endauth
            
            @guest
                <div class="pt-4 space-y-3 border-t border-gray-200">
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-center text-gray-600 hover:text-gray-900">Login</a>
                    <a href="{{ route('register') }}" class="block px-4 py-2 text-center bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg">Get Started Free</a>
                </div>
            @endguest
            
            @auth
                <div class="pt-4 space-y-3 border-t border-gray-200">
                    <div class="px-4 py-2 text-gray-600">Welcome, {{ Auth::user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 text-center text-gray-600 hover:text-gray-900">Logout</button>
                    </form>
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-center bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg">Dashboard</a>
                </div>
            @endauth
        </div>
    </div>
</nav>