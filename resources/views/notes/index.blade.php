@extends('layouts.dashboard')

@section('title', 'My Notes - StudyForge AI')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">My AI Notes</h1>
            <p class="text-gray-600 mt-1">All your generated study notes in one place</p>
        </div>
        <a href="{{ route('notes.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Generate New Notes
        </a>
    </div>
    
    <!-- Notes Grid -->
    @if($notes->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($notes as $note)
        <div class="group bg-white rounded-2xl border border-gray-200 hover:border-green-300 transition-all duration-300 hover:transform hover:scale-105 shadow-md hover:shadow-xl">
            <div class="p-6">
                <!-- Status Badge -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full 
                            @if($note->status == 'completed') bg-green-500 animate-pulse
                            @elseif($note->status == 'processing') bg-yellow-500 animate-pulse
                            @else bg-red-500 @endif">
                        </div>
                        <span class="text-xs text-gray-600">
                            {{ ucfirst($note->status) }}
                        </span>
                    </div>
                    <span class="text-xs text-purple-600 font-medium">{{ $note->getToneLabelAttribute() }}</span>
                </div>
                
                <!-- Title -->
                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $note->title }}</h3>
                
                <!-- Topic -->
                @if($note->topic)
                <p class="text-sm text-green-600 mb-3">Topic: {{ $note->topic }}</p>
                @endif
                
                <!-- Metadata -->
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                    <span>{{ $note->created_at->format('M d, Y') }}</span>
                    <span>{{ $note->word_count }} words</span>
                </div>
                
                <!-- Actions -->
                <div class="flex items-center space-x-3">
                    @if($note->status == 'completed')
                    <a href="{{ route('notes.show', $note) }}" class="flex-1 text-center px-3 py-2 bg-gradient-to-r from-green-100 to-purple-100 text-green-700 font-medium rounded-lg hover:from-green-200 hover:to-purple-200 transition">
                        View Notes
                    </a>
                    @elseif($note->status == 'failed')
                    <form action="{{ route('notes.regenerate', $note) }}" method="POST" class="flex-1">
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
                        Processing...
                    </div>
                    @endif
                    
                    @if($note->status != 'processing')
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="inline" onsubmit="return confirm('Delete this note?')">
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
        {{ $notes->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-12 text-center">
        <div class="text-6xl mb-4">📝</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No notes yet</h3>
        <p class="text-gray-600 mb-6">Generate your first AI-powered study notes</p>
        <a href="{{ route('notes.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition">
            Create Your First Note
        </a>
    </div>
    @endif
</div>
@endsection