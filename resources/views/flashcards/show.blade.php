@extends('layouts.dashboard')

@section('title', $flashcard->title . ' - Flashcards')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('flashcards.index') }}" class="inline-flex items-center text-gray-600 hover:text-green-600 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Flashcards
        </a>
        
        <form action="{{ route('flashcards.destroy', $flashcard) }}" method="POST" onsubmit="return confirm('Delete these flashcards?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700 transition font-medium">
                Delete Set
            </button>
        </form>
    </div>
    
    <!-- Header Info -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent mb-2">{{ $flashcard->title }}</h1>
                @if($flashcard->topic)
                <p class="text-green-600">Topic: {{ $flashcard->topic }}</p>
                @endif
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $flashcard->difficulty_badge_attribute }}">
                    {{ ucfirst($flashcard->difficulty) }}
                </span>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                    {{ $flashcard->card_count }} cards
                </span>
            </div>
        </div>
        
        <!-- Progress -->
        <div class="mt-4">
            <div class="flex justify-between text-sm text-gray-600 mb-2">
                <span>Mastery Level {{ $flashcard->review_level }}/5</span>
                <span>{{ $flashcard->review_progress }}%</span>
            </div>
            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-green-500 to-purple-600 rounded-full transition-all duration-500" style="width: {{ $flashcard->review_progress }}%"></div>
            </div>
        </div>
    </div>
    
    <!-- Flashcard Study Area -->
    <div x-data="flashcardStudy()" x-init="initCards({{ json_encode($flashcard->cards) }})" class="space-y-6">
        <!-- Progress Counter -->
        <div class="text-center">
            <p class="text-gray-600" x-text="`Card ${currentIndex + 1} of ${cards.length}`"></p>
            <div class="w-32 h-1 bg-gray-200 rounded-full mx-auto mt-2 overflow-hidden">
                <div class="h-full bg-gradient-to-r from-green-500 to-purple-600 rounded-full transition-all duration-300" :style="`width: ${((currentIndex + 1) / cards.length) * 100}%`"></div>
            </div>
        </div>
        
        <!-- Flashcard -->
        <div class="perspective-1000 cursor-pointer" @click="flipCard">
            <div class="relative w-full h-96" :class="{ 'flipped': isFlipped }">
                <!-- Front -->
                <div class="absolute inset-0 bg-white rounded-2xl shadow-lg border border-gray-200 p-8 backface-hidden transition-all duration-500 flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-green-600 text-sm mb-4 font-semibold">📖 Question</div>
                        <p class="text-gray-900 text-xl leading-relaxed" x-text="currentCard.front"></p>
                        <div class="absolute bottom-6 left-0 right-0 text-center text-gray-500 text-sm">
                            Click to reveal answer
                        </div>
                    </div>
                </div>
                
                <!-- Back -->
                <div class="absolute inset-0 bg-white rounded-2xl shadow-lg border border-gray-200 p-8 backface-hidden rotate-y-180 transition-all duration-500 flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-purple-600 text-sm mb-4 font-semibold">✨ Answer</div>
                        <p class="text-gray-700 text-lg leading-relaxed" x-text="currentCard.back"></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Navigation Buttons -->
        <div class="flex justify-between gap-4">
            <button @click="previousCard" :disabled="currentIndex === 0"
                class="px-6 py-3 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-200 transition disabled:opacity-50 disabled:cursor-not-allowed font-medium">
                ← Previous
            </button>
            
            <div class="flex gap-3">
                <button @click="markCard(false)" 
                    class="px-6 py-3 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition font-medium">
                    ❌ Need Practice
                </button>
                <button @click="markCard(true)"
                    class="px-6 py-3 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition font-medium">
                    ✅ Got It
                </button>
            </div>
            
            <button @click="nextCard" :disabled="currentIndex === cards.length - 1"
                class="px-6 py-3 bg-gray-100 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-200 transition disabled:opacity-50 disabled:cursor-not-allowed font-medium">
                Next →
            </button>
        </div>
        
        <!-- Completion Message -->
        <div x-show="showCompletion" x-transition class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 text-center">
            <div class="text-6xl mb-4">🎉</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Great job!</h3>
            <p class="text-gray-600 mb-4">You've completed this flashcard set!</p>
            <a href="{{ route('flashcards.index') }}" class="inline-block px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
                Back to Dashboard
            </a>
        </div>
    </div>
</div>

<style>
    .perspective-1000 {
        perspective: 1000px;
    }
    
    .backface-hidden {
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
    }
    
    .rotate-y-180 {
        transform: rotateY(180deg);
    }
    
    .flipped .backface-hidden:first-child {
        transform: rotateY(180deg);
    }
    
    .flipped .backface-hidden:last-child {
        transform: rotateY(0deg);
    }
</style>

<script>
    function flashcardStudy() {
        return {
            cards: [],
            currentIndex: 0,
            isFlipped: false,
            showCompletion: false,
            
            initCards(cards) {
                this.cards = cards;
            },
            
            get currentCard() {
                return this.cards[this.currentIndex] || { front: '', back: '' };
            },
            
            flipCard() {
                this.isFlipped = !this.isFlipped;
            },
            
            async markCard(known) {
                const response = await fetch(`{{ route('flashcards.review', $flashcard) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        card_index: this.currentIndex,
                        known: known
                    })
                });
                
                if (response.ok) {
                    const data = await response.json();
                    
                    // Show toast message (you can implement a proper toast)
                    console.log(data.message);
                    
                    // Move to next card
                    if (this.currentIndex < this.cards.length - 1) {
                        this.currentIndex++;
                        this.isFlipped = false;
                    } else {
                        this.showCompletion = true;
                    }
                }
            },
            
            nextCard() {
                if (this.currentIndex < this.cards.length - 1) {
                    this.currentIndex++;
                    this.isFlipped = false;
                }
            },
            
            previousCard() {
                if (this.currentIndex > 0) {
                    this.currentIndex--;
                    this.isFlipped = false;
                }
            }
        }
    }
</script>
@endsection