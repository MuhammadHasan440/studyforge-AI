<section id="features" class="py-24 bg-gradient-to-b from-white to-soft-green/30 relative z-10">
    <div class="container-custom">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 gradient-text">
                Powerful Features for Modern Students
            </h2>
            <p class="text-xl text-gray-600">
                Everything you need to excel in your studies, powered by cutting-edge AI technology.
            </p>
        </div>
        
        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($features as $feature)
            <div class="group relative bg-white rounded-2xl p-6 border border-gray-200 hover:border-green-300 transition-all duration-300 hover:transform hover:scale-105 hover:shadow-xl">
                <!-- Glow Effect - Fixed z-index -->
                <div class="absolute inset-0 bg-gradient-to-r from-green-500/5 to-purple-600/5 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-0"></div>
                
                <!-- Icon -->
                <div class="text-5xl mb-4 transform group-hover:scale-110 transition-transform duration-300 relative z-10">
                    {{ $feature['icon'] }}
                </div>
                
                <!-- Content -->
                <h3 class="text-xl font-bold text-gray-900 mb-2 relative z-10">{{ $feature['title'] }}</h3>
                <p class="text-gray-600 relative z-10">{{ $feature['description'] }}</p>
                
                <!-- Learn More Link - Fixed with higher z-index -->
                <a href="{{ route('feature.redirect', $feature['slug'] ?? Str::slug($feature['title'])) }}" 
                   aria-label="Learn more about {{ $feature['title'] }}"
                   class="inline-flex items-center mt-4 text-green-600 hover:text-purple-600 transition-colors font-medium group relative z-20 cursor-pointer"
                   onclick="console.log('Link clicked: {{ $feature['title'] }}')">
                    Learn more 
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">No features available at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>