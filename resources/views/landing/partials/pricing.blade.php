<section id="pricing" class="py-24">
    <div class="container-custom">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 gradient-text">
                Simple, Transparent Pricing
            </h2>
            <p class="text-xl text-gray-600">
                Choose the plan that fits your study needs. Start free, upgrade anytime.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($pricingPlans as $plan)
            <div class="relative {{ isset($plan['popular']) ? 'transform scale-105' : '' }}">
                @if(isset($plan['popular']))
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-gradient-to-r from-green-500 to-purple-600 text-white px-4 py-1 rounded-full text-sm font-semibold">
                        Most Popular
                    </span>
                </div>
                @endif
                
                <div class="bg-white rounded-2xl p-8 border {{ isset($plan['popular']) ? 'border-green-300 shadow-lg' : 'border-gray-200' }} hover:border-purple-300 transition-all duration-300 h-full hover:shadow-xl">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan['name'] }}</h3>
                    <p class="text-gray-600 mb-4">{{ $plan['description'] }}</p>
                    
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-gray-900">{{ $plan['price'] }}</span>
                        <span class="text-gray-500">/ {{ $plan['period'] }}</span>
                    </div>
                    
                    <ul class="space-y-3 mb-8">
                        @foreach($plan['features'] as $feature)
                        <li class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700 text-sm">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                    
                    <a style="background: linear-gradient(135deg, #22c55e, #9333ea);" href="#" class="block text-center px-6 py-3 rounded-lg font-semibold transition-all duration-300 {{ $plan['button_class'] }}">
                        {{ $plan['button_text'] }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>