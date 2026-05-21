@extends('layouts.dashboard')

@section('title', 'Flashcards - StudyForge AI')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold gradient-text">Flashcards</h1>
            <p class="text-gray-400 mt-1">AI-powered flashcards with spaced repetition</p>
        </div>
        <a href="{{ route('flashcards.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white font-semibold rounded-lg hover:shadow-glow-md transition-all transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Generate Flashcards
        </a>
    </div>
    
    <!-- Flashcards Grid -->
    @if($flashcards->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($flashcards as $card)
        <div class="group glass rounded-2xl border border-purple-glow/20 hover:border-purple-glow/50 transition-all duration-300 hover:transform hover:scale-105">
            <div class="p-6">
                <!-- Status & Difficulty -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full 
                            @if($card->status == 'completed') bg-green-500 animate-pulse
                            @elseif($card->status == 'processing') bg-yellow-500 animate-pulse
                            @else bg-red-500 @endif">
                        </div>
                        <span class="text-xs text-gray-400">
                            {{ ucfirst($card->status) }}
                        </span>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full text-white {{ $card->difficulty_badge_attribute }}">
                        {{ ucfirst($card->difficulty) }}
                    </span>
                </div>
                
                <!-- Title -->
                <h3 class="text-xl font-bold text-white mb-2">{{ $card->title }}</h3>
                
                <!-- Topic -->
                @if($card->topic)
                <p class="text-sm text-purple-400 mb-3">{{ $card->topic }}</p>
                @endif
                
                <!-- Stats -->
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                    <span>{{ $card->card_count }} cards</span>
                    <span>{{ $card->created_at->format('M d, Y') }}</span>
                </div>
                
                <!-- Review Status -->
                @if($card->status == 'completed')
                <div class="mb-4">
                    <div class="flex justify-between text-xs text-gray-400 mb-1">
                        <span>Mastery Level</span>
                        <span>{{ $card->review_level }}/5</span>
                    </div>
                    <div class="h-2 bg-dark-navy rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-purple-600 to-blue-500 rounded-full transition-all duration-500" style="width: {{ $card->review_progress }}%"></div>
                    </div>
                    @if($card->isDueForReview())
                    <p class="text-green-400 text-xs mt-1">📚 Due for review!</p>
                    @elseif($card->next_review_date)
                    <p class="text-gray-500 text-xs mt-1">Next review: {{ $card->next_review_date->format('M d, Y') }}</p>
                    @endif
                </div>
                @endif
                
                <!-- Actions -->
                <div class="flex items-center space-x-3">
                    @if($card->status == 'completed')
                    <a href="{{ route('flashcards.show', $card) }}" class="flex-1 text-center px-3 py-2 bg-purple-600/20 text-purple-400 rounded-lg hover:bg-purple-600/30 transition">
                        Study Now
                    </a>
                    @elseif($card->status == 'failed')
                    <form action="{{ route('flashcards.regenerate', $card) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2 bg-yellow-600/20 text-yellow-400 rounded-lg hover:bg-yellow-600/30 transition">
                            Retry
                        </button>
                    </form>
                    @else
                    <div class="flex-1 text-center px-3 py-2 bg-gray-600/20 text-gray-400 rounded-lg">
                        <svg class="inline w-4 h-4 animate-spin mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Generating...
                    </div>
                    @endif
                    
                    @if($card->status != 'processing')
                    <form action="{{ route('flashcards.destroy', $card) }}" method="POST" class="inline" onsubmit="return confirm('Delete these flashcards?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-400 hover:text-red-300 transition">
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
        {{ $flashcards->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="glass rounded-2xl p-12 text-center">
        <div class="text-6xl mb-4">🃏</div>
        <h3 class="text-xl font-bold text-white mb-2">No flashcards yet</h3>
        <p class="text-gray-400 mb-6">Generate your first AI-powered flashcard set</p>
        <a href="{{ route('flashcards.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-blue-500 text-white rounded-lg hover:shadow-glow-md transition">
            Create Your First Flashcards
        </a>
    </div>
    @endif
</div>
@endsection