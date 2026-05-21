<section id="features" class="py-24 bg-gradient-to-b from-dark-bg to-navy/30">
    <div class="container-custom">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 gradient-text">
                Powerful Features for Modern Students
            </h2>
            <p class="text-xl text-gray-300">
                Everything you need to excel in your studies, powered by cutting-edge AI technology.
            </p>
        </div>
        
        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($features as $feature)
            <div class="group relative bg-navy/50 backdrop-blur-sm rounded-2xl p-6 border border-purple-glow/20 hover:border-purple-glow/50 transition-all duration-300 hover:transform hover:scale-105 hover:shadow-glow-lg">
                <!-- Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-purple-glow/10 to-neon-blue/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <!-- Icon -->
                <div class="text-5xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                    {{ $feature['icon'] }}
                </div>
                
                <!-- Content -->
                <h3 class="text-xl font-bold text-white mb-2">{{ $feature['title'] }}</h3>
                <p class="text-gray-400">{{ $feature['description'] }}</p>
                
                <!-- Learn More Link -->
                <a href="#" class="inline-flex items-center mt-4 text-neon-blue hover:text-purple-glow transition-colors">
                    Learn more 
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>