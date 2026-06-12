<section class="relative overflow-hidden pt-20 pb-32">
    <!-- Background Effects -->
    <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 via-transparent to-purple-600/5"></div>
    <div class="absolute top-20 left-1/4 w-96 h-96 bg-green-500/15 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-1/4 w-96 h-96 bg-purple-600/15 rounded-full blur-3xl animate-pulse delay-1000"></div>
    
    <div class="container-custom relative z-10">
        <div class="text-center max-w-4xl mx-auto">
            <!-- Badge with Link -->
            <a href="/features" class="inline-block">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-gradient-to-r from-green-100 to-purple-100 border border-green-200 mb-6 hover:shadow-md transition-all duration-300 group">
                    <span class="text-green-600 text-xs font-semibold group-hover:text-green-700">✨ AI-Powered Learning</span>
                </div>
            </a>
            
            <!-- Animated Gradient Heading -->
            <h1 class="text-5xl md:text-7xl font-bold mb-6 bg-gradient-to-r from-green-500 via-purple-600 to-green-500 bg-clip-text text-transparent animate-gradient bg-300%">
                Your AI Study<br>Operating System
            </h1>
            
            <!-- Description -->
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Transform your learning with AI-powered notes, intelligent quizzes, and personalized study plans. 
                Join 10,000+ students who study smarter, not harder.
            </p>
            
            <!-- CTA Buttons with Links -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="/register" class="px-8 py-4 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    Start Studying Free →
                </a>
                <button onclick="openVideoModal()" class="px-8 py-4 bg-white border border-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gradient-to-r hover:from-green-50 hover:to-purple-50 transition-all duration-300 cursor-pointer">
                    Watch Demo Video
                </button>
            </div>
            
            <!-- Floating Dashboard Preview Card with Links -->
            <div class="relative mt-16">
                <div class="absolute inset-0 bg-gradient-to-r from-green-500 to-purple-600 rounded-2xl blur-2xl opacity-30 animate-pulse"></div>
                <div class="relative bg-white rounded-2xl border border-gray-200 p-6 shadow-xl">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <div class="flex-1 text-center text-xs text-gray-500">AI Dashboard Preview</div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Today's Tasks Card with Link -->
                        <a href="/tasks" class="block bg-gray-50 rounded-lg p-4 border border-gray-200 hover:shadow-md transition-all duration-300 hover:border-green-200 group">
                            <div class="text-green-500 text-2xl mb-2">📝</div>
                            <div class="text-gray-900 text-sm font-semibold group-hover:text-green-600">Today's Tasks</div>
                            <div class="text-gray-500 text-xs">3 assignments due</div>
                        </a>
                        
                        <!-- AI Study Assistant Card with Link -->
                        <a href="/ai-assistant" class="block bg-gray-50 rounded-lg p-4 border border-gray-200 hover:shadow-md transition-all duration-300 hover:border-purple-200 group">
                            <div class="text-purple-600 text-2xl mb-2">🤖</div>
                            <div class="text-gray-900 text-sm font-semibold group-hover:text-purple-600">AI Study Assistant</div>
                            <div class="text-gray-500 text-xs">Ready to help</div>
                        </a>
                        
                        <!-- Study Streak Card with Link -->
                        <a href="/profile" class="block bg-gray-50 rounded-lg p-4 border border-gray-200 hover:shadow-md transition-all duration-300 hover:border-green-200 group">
                            <div class="text-green-500 text-2xl mb-2">📊</div>
                            <div class="text-gray-900 text-sm font-semibold group-hover:text-green-600">Study Streak</div>
                            <div class="text-gray-500 text-xs">12 days 🔥</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Video Modal -->
<div id="videoModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4" onclick="closeVideoModal()">
    <div class="relative max-w-5xl w-full mx-auto" onclick="event.stopPropagation()">
        <!-- Close Button -->
        <button onclick="closeVideoModal()" class="absolute -top-12 right-0 text-white hover:text-gray-300 transition-colors duration-200 text-3xl">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        
        <!-- Video Container -->
        <div class="relative bg-black rounded-2xl overflow-hidden shadow-2xl">
            <div class="relative pb-[56.25%] h-0">
                <iframe id="demoVideo" 
                    class="absolute top-0 left-0 w-full h-full" 
                    src="https://youtu.be/mHjxsB4IOco?si=6QX_Tw-tHvoxdQhY" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>
        
        <!-- Video Info -->
        <div class="mt-4 text-white text-center">
            <h3 class="text-xl font-semibold mb-1">Watch Demo Video</h3>
            <p class="text-gray-400 text-sm">See how AI Study OS transforms your learning experience</p>
        </div>
    </div>
</div>

<!-- CSS Animations -->
<style>
@keyframes gradient {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}
.animate-gradient {
    background-size: 300% 300%;
    animation: gradient 3s ease infinite;
}
.delay-1000 {
    animation-delay: 1s;
}
</style>

<script>
// You can change this to your actual demo video URL
const DEMO_VIDEO_URL = "https://www.youtube.com/embed/dQw4w9WgXcQ";
// Alternative: Use a specific start time
// const DEMO_VIDEO_URL = "https://www.youtube.com/embed/dQw4w9WgXcQ?start=30";
// Or use Vimeo
// const DEMO_VIDEO_URL = "https://player.vimeo.com/video/76979871";
// Or use a local video file
// const DEMO_VIDEO_URL = "/videos/demo-video.mp4";

function openVideoModal() {
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('demoVideo');
    
    // Show modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
    
    // Set video URL with autoplay
    iframe.src = DEMO_VIDEO_URL + (DEMO_VIDEO_URL.includes('?') ? '&autoplay=1' : '?autoplay=1');
}

function closeVideoModal() {
    const modal = document.getElementById('videoModal');
    const iframe = document.getElementById('demoVideo');
    
    // Hide modal
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    
    // Restore body scroll
    document.body.style.overflow = '';
    
    // Stop video by clearing src
    iframe.src = '';
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('videoModal');
        if (modal && !modal.classList.contains('hidden')) {
            closeVideoModal();
        }
    }
});
</script>