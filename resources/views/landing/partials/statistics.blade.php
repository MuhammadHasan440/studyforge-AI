<section class="py-24 bg-navy/30">
    <div class="container-custom">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($statistics as $stat)
            <div x-data="{ count: 0 }" x-init="
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const target = {{ preg_replace('/[^0-9]/', '', $stat['value']) }};
                            let start = 0;
                            const increment = target / 50;
                            const timer = setInterval(() => {
                                start += increment;
                                if (start >= target) {
                                    count = target;
                                    clearInterval(timer);
                                } else {
                                    count = Math.floor(start);
                                }
                            }, 30);
                            observer.disconnect();
                        }
                    });
                });
                observer.observe($el);
            " class="text-center group">
                <div class="text-5xl mb-3 transform group-hover:scale-110 transition-transform duration-300">
                    {{ $stat['icon'] }}
                </div>
                <div class="text-4xl md:text-5xl font-bold gradient-text mb-2">
                    <span x-text="count"></span>{{ str_replace('0', '', $stat['value']) }}
                </div>
                <div class="text-gray-400 font-medium">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>