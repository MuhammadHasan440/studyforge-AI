<section id="testimonials" class="py-24 bg-gradient-to-b from-navy/30 to-dark-bg">
    <div class="container-custom">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 gradient-text">
                Loved by Students Worldwide
            </h2>
            <p class="text-xl text-gray-300">
                Join thousands of students who have transformed their study habits.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
            <div class="group relative bg-navy/50 backdrop-blur-sm rounded-2xl p-6 border border-purple-glow/20 hover:border-purple-glow/50 transition-all duration-300">
                <!-- Quote Icon -->
                <div class="text-6xl text-purple-glow/20 absolute top-4 right-4">"</div>
                
                <!-- Rating -->
                <div class="flex mb-4">
                    @for($i = 0; $i < $testimonial['rating']; $i++)
                    <svg class="w-5 h-5 text-yellow-500 fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                    </svg>
                    @endfor
                </div>
                
                <!-- Content -->
                <p class="text-gray-300 mb-6 relative z-10">"{{ $testimonial['content'] }}"</p>
                
                <!-- Author -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-glow to-neon-blue flex items-center justify-center text-white font-bold">
                        {{ $testimonial['avatar'] }}
                    </div>
                    <div>
                        <div class="text-white font-semibold">{{ $testimonial['name'] }}</div>
                        <div class="text-gray-400 text-sm">{{ $testimonial['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>