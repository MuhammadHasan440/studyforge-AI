@extends('layouts.dashboard')

@section('title', 'Study Plans - StudyForge AI')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">Study Plans</h1>
            <p class="text-gray-600 mt-1">AI-powered personalized study roadmaps</p>
        </div>
        <a href="{{ route('study-plans.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create Study Plan
        </a>
    </div>
    
    <!-- Study Plans Grid -->
    @if($studyPlans->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($studyPlans as $plan)
        <div class="group bg-white rounded-2xl border border-gray-200 hover:border-green-300 transition-all duration-300 hover:transform hover:scale-105 shadow-md hover:shadow-xl">
            <div class="p-6">
                <!-- Status Badge -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full 
                            @if($plan->status == 'completed') bg-green-500 animate-pulse
                            @elseif($plan->status == 'processing') bg-yellow-500 animate-pulse
                            @else bg-red-500 @endif">
                        </div>
                        <span class="text-xs text-gray-600">
                            {{ ucfirst($plan->status) }}
                        </span>
                    </div>
                    @if($plan->exam_date)
                    <span class="text-xs text-green-600 font-medium">{{ $plan->days_remaining }} days left</span>
                    @endif
                </div>
                
                <!-- Title -->
                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $plan->title }}</h3>
                
                <!-- Goal Preview -->
                <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ Str::limit($plan->goal, 80) }}</p>
                
                <!-- Subjects -->
                <div class="flex flex-wrap gap-1 mb-4">
                    @foreach(array_slice($plan->subjects, 0, 3) as $subject)
                    <span class="text-xs px-2 py-1 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full font-medium">{{ $subject }}</span>
                    @endforeach
                    @if(count($plan->subjects) > 3)
                    <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full font-medium">+{{ count($plan->subjects) - 3 }}</span>
                    @endif
                </div>
                
                <!-- Metadata -->
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                    <span>{{ $plan->created_at->format('M d, Y') }}</span>
                    <span>{{ $plan->study_hours_per_day }} hrs/day</span>
                </div>
                
                <!-- Progress Bar (if exam date set) -->
                @if($plan->exam_date && $plan->status == 'completed')
                <div class="mb-4">
                    <div class="flex justify-between text-xs text-gray-600 mb-1">
                        <span>Progress</span>
                        <span>{{ $plan->progress_percentage }}%</span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-green-500 to-purple-600 rounded-full transition-all duration-500" style="width: {{ $plan->progress_percentage }}%"></div>
                    </div>
                </div>
                @endif
                
                <!-- Actions -->
                <div class="flex items-center space-x-3">
                    @if($plan->status == 'completed')
                    <a href="{{ route('study-plans.show', $plan) }}" class="flex-1 text-center px-3 py-2 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 font-medium rounded-lg hover:from-green-200 hover:to-purple-200 transition">
                        View Plan
                    </a>
                    @elseif($plan->status == 'failed')
                    <form action="{{ route('study-plans.regenerate', $plan) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2 bg-yellow-100 text-yellow-700 font-medium rounded-lg hover:bg-yellow-200 transition">
                            Retry
                        </button>
                    </form>
                    @else
                    <div class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-500 rounded-lg">
                        <svg class="inline w-4 h-4 animate-spin mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Generating...
                    </div>
                    @endif
                    
                    @if($plan->status != 'processing')
                    <form action="{{ route('study-plans.destroy', $plan) }}" method="POST" class="inline" onsubmit="return confirm('Delete this study plan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-500 hover:text-red-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $studyPlans->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-12 text-center">
        <div class="text-6xl mb-4">📅</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No study plans yet</h3>
        <p class="text-gray-600 mb-6">Create your first AI-powered study roadmap</p>
        <a href="{{ route('study-plans.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
            Create Your First Plan
        </a>
    </div>
    @endif
</div>
@endsection