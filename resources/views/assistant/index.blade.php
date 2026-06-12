@extends('layouts.dashboard')

@section('title', 'AI Assistant - StudyForge AI')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-purple-600 bg-clip-text text-transparent">AI Assistant</h1>
        <p class="text-gray-600 mt-1">Your intelligent study companion, powered by AI</p>
    </div>
    
    <!-- Main Chat Interface -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-200">
        <div class="grid grid-cols-1 lg:grid-cols-4 h-[600px]">
            <!-- Sidebar -->
            <div class="border-r border-gray-200 bg-gray-50/50 p-4">
                <a href="{{ route('assistant.index') }}" class="w-full mb-4 px-4 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all text-center block font-medium">
                    + New Chat
                </a>
                
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Recent Conversations</h3>
                <div class="space-y-2">
                    @forelse($conversations as $conv)
                    <a href="{{ route('assistant.show', $conv) }}" class="block p-3 rounded-lg hover:bg-gray-100 transition-all group">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="text-sm text-gray-900 truncate font-medium">{{ $conv->title }}</p>
                                <p class="text-xs text-gray-500">{{ $conv->formatted_date }}</p>
                            </div>
                            <form action="{{ route('assistant.destroy', $conv) }}" method="POST" onsubmit="return confirm('Delete this conversation?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="opacity-0 group-hover:opacity-100 text-red-500 hover:text-red-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </a>
                    @empty
                    <p class="text-gray-500 text-sm text-center py-4">No conversations yet.<br>Start a new chat!</p>
                    @endforelse
                </div>
            </div>
            
            <!-- Chat Area -->
            <div class="lg:col-span-3 flex flex-col" x-data="chatAssistant()" x-init="init()">
                <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gradient-to-br from-green-50/30 to-purple-50/30" id="chatMessages">
                    <div class="text-center text-gray-500 py-12">
                        <div class="text-6xl mb-4">🤖</div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Welcome to StudyForge AI Assistant</h3>
                        <p class="text-sm text-gray-600">Ask me anything about your studies, coding, exam prep, or productivity!</p>
                        <div class="flex flex-wrap justify-center gap-2 mt-4">
                            <button @click="sendQuickMessage('Explain recursion in simple terms')" class="px-3 py-1 text-xs bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full hover:from-green-200 hover:to-purple-200 transition font-medium">Explain recursion</button>
                            <button @click="sendQuickMessage('Create a 7-day study plan for finals')" class="px-3 py-1 text-xs bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full hover:from-green-200 hover:to-purple-200 transition font-medium">7-day study plan</button>
                            <button @click="sendQuickMessage('How can I improve my GPA?')" class="px-3 py-1 text-xs bg-gradient-to-r from-green-100 to-purple-100 text-green-700 rounded-full hover:from-green-200 hover:to-purple-200 transition font-medium">Improve GPA</button>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 p-4 bg-white">
                    <form @submit.prevent="sendMessage()" class="flex gap-3">
                        <textarea x-model="currentMessage" @keydown.enter.prevent="if(!$event.shiftKey){sendMessage();}" 
                            placeholder="Ask me anything..." rows="1"
                            class="flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all resize-none"></textarea>
                        <button type="submit" :disabled="isLoading || !currentMessage.trim()"
                            class="px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed font-medium">
                            <span x-show="!isLoading">Send</span>
                            <span x-show="isLoading" class="inline-flex items-center">
                                <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </span>
                        </button>
                    </form>
                    <p class="text-xs text-gray-500 mt-2">Press Enter to send, Shift+Enter for new line</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function chatAssistant() {
    return {
        currentMessage: '',
        isLoading: false,
        conversationId: null,
        
        init() {
            // Load conversation if ID exists
            if (window.location.pathname !== '/assistant') {
                this.loadConversation();
            }
        },
        
        loadConversation() {
            // Load existing messages from server-side rendered content
            const messages = document.querySelectorAll('.chat-message');
            // This is handled server-side for existing conversations
        },
        
        async sendMessage() {
            if (!this.currentMessage.trim() || this.isLoading) return;
            
            const message = this.currentMessage;
            this.currentMessage = '';
            this.isLoading = true;
            
            // Add user message to UI
            this.addMessage(message, 'user');
            
            try {
                const response = await fetch('{{ route("assistant.chat") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: message,
                        conversation_id: this.conversationId
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.conversationId = data.conversation_id;
                    this.addMessage(data.assistant_message.message, 'assistant');
                    
                    // Update URL if new conversation
                    if (window.location.pathname === '/assistant') {
                        window.history.pushState({}, '', `/assistant/${this.conversationId}`);
                    }
                } else {
                    this.addMessage(data.error || 'Sorry, something went wrong. Please try again.', 'error');
                }
            } catch (error) {
                this.addMessage('Network error. Please check your connection.', 'error');
            } finally {
                this.isLoading = false;
                this.scrollToBottom();
            }
        },
        
        addMessage(content, role) {
            const container = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${role === 'user' ? 'text-right' : 'text-left'} mb-4 animate-fade-in-up`;
            
            const bubbleClass = role === 'user' 
                ? 'bg-gradient-to-r from-green-500 to-purple-600 text-white ml-auto' 
                : role === 'error' 
                    ? 'bg-red-100 text-red-700 border border-red-200'
                    : 'bg-gray-100 text-gray-900';
            
            const alignment = role === 'user' ? 'ml-auto' : 'mr-auto';
            
            messageDiv.innerHTML = `
                <div class="inline-block max-w-[80%] ${alignment}">
                    <div class="rounded-2xl p-4 ${bubbleClass}">
                        <p class="whitespace-pre-wrap">${this.escapeHtml(content)}</p>
                    </div>
                    <p class="text-xs text-gray-500 mt-1 ${role === 'user' ? 'text-right' : 'text-left'}">
                        ${new Date().toLocaleTimeString()}
                    </p>
                </div>
            `;
            
            container.appendChild(messageDiv);
            this.scrollToBottom();
        },
        
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },
        
        scrollToBottom() {
            const container = document.getElementById('chatMessages');
            container.scrollTop = container.scrollHeight;
        },
        
        sendQuickMessage(message) {
            this.currentMessage = message;
            this.sendMessage();
        }
    }
}
</script>

<style>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fadeInUp 0.3s ease-out;
}
</style>
@endsection