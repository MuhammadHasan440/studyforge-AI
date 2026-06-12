@extends('layouts.dashboard')

@section('title', $conversation->title . ' - AI Assistant')

@section('content')
<div class="h-full w-full" style="height: calc(100vh - 80px);">
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-200 h-full">
        <div class="grid grid-cols-1 lg:grid-cols-4 h-full">
            <!-- Sidebar -->
            <div class="border-r border-gray-200 bg-gray-50/50 p-4 overflow-y-auto">
                <a href="{{ route('assistant.index') }}" class="w-full mb-4 px-4 py-2 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all text-center block font-medium">
                    + New Chat
                </a>
                
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Recent Conversations</h3>
                <div class="space-y-2">
                    @foreach($conversations as $conv)
                    <a href="{{ route('assistant.show', $conv) }}" class="group block p-3 rounded-lg transition-all {{ $conv->id === $conversation->id ? 'bg-gradient-to-r from-green-50 to-purple-50 border border-green-200' : 'hover:bg-gray-100' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="text-sm {{ $conv->id === $conversation->id ? 'text-green-700 font-semibold' : 'text-gray-900' }}">{{ $conv->title }}</p>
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
                    @endforeach
                </div>
            </div>
            
            <!-- Chat Area -->
            <div class="lg:col-span-3 flex flex-col h-full min-h-0" x-data="chatAssistant()" x-init="init()">
                <!-- Messages Container - Only this scrolls -->
                <div class="flex-1 min-h-0 overflow-y-auto p-6 space-y-4 bg-gradient-to-br from-green-50/30 to-purple-50/30" x-ref="chatMessages" 
                     style="overflow-y: auto !important; min-height: 0;">
                    @foreach($messages as $message)
                    <div class="chat-message {{ $message->isUser() ? 'text-right' : 'text-left' }} mb-4">
                        <div class="inline-block max-w-[85%] {{ $message->isUser() ? 'ml-auto' : 'mr-auto' }}">
                            <div class="rounded-2xl p-4 {{ $message->isUser() ? 'bg-gradient-to-r from-green-500 to-purple-600 text-white' : 'bg-gray-100 text-gray-900' }}">
                                <p class="whitespace-pre-wrap break-all overflow-wrap-anywhere {{ $message->isUser() ? 'text-white' : 'text-gray-900' }}">{{ $message->message }}</p>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 {{ $message->isUser() ? 'text-right' : 'text-left' }}">
                                {{ $message->formatted_date }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Input Area - Fixed at bottom -->
                <div class="border-t border-gray-200 p-4 bg-white flex-shrink-0">
                    <form @submit.prevent="sendMessage()" class="flex gap-3">
                        <textarea x-model="currentMessage" @keydown.enter.prevent="if(!$event.shiftKey){sendMessage();}" 
                            placeholder="Ask me anything..." rows="1"
                            class="flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-500 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-500/20 transition-all resize-none"
                            style="min-height: 50px; max-height: 120px;"></textarea>
                        <button type="submit" :disabled="isLoading || !currentMessage.trim()"
                            class="px-6 py-3 bg-gradient-to-r from-green-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed flex-shrink-0 font-medium">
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

<style>
/* Ensure the main container takes full height */
#app, .dashboard-container, main {
    height: 100%;
}

/* Only chat messages container scrolls */
.flex-1.overflow-y-auto {
    overflow-y: auto !important;
    scroll-behavior: smooth;
}

/* Custom scrollbar for chat messages */
.flex-1.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.flex-1.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.flex-1.overflow-y-auto::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #22c55e, #8b5cf6);
    border-radius: 10px;
}

.flex-1.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #16a34a, #7c3aed);
}

/* Text wrapping */
.break-words {
    word-wrap: break-word;
    word-break: break-word;
    white-space: pre-wrap;
}

/* Message animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chat-message {
    animation: fadeIn 0.3s ease-out;
}

/* Fix for dashboard layout */
.dashboard-container {
    height: 100vh;
    display: flex;
    flex-direction: column;
}

main {
    flex: 1;
    overflow: hidden;
}
</style>

<script>
function chatAssistant() {
    return {
        currentMessage: '',
        isLoading: false,
        conversationId: {{ $conversation->id }},
        
        init() {
            // Scroll to bottom on load
            this.$nextTick(() => {
                this.scrollToBottom();
            });
            
            // Auto-resize textarea
            const textarea = document.querySelector('textarea');
            if (textarea) {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 120) + 'px';
                });
            }
        },
        
        async sendMessage() {
            if (!this.currentMessage.trim() || this.isLoading) return;
            
            const message = this.currentMessage;
            this.currentMessage = '';
            this.isLoading = true;
            
            // Reset textarea height
            const textarea = document.querySelector('textarea');
            if (textarea) {
                textarea.style.height = 'auto';
            }
            
            // Add user message to UI
            this.addMessage(message, 'user');
            
            try {
                const response = await fetch('{{ route("assistant.chat") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        message: message,
                        conversation_id: this.conversationId
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.addMessage(data.assistant_message.message, 'assistant');
                } else {
                    this.addMessage(data.error || 'Sorry, something went wrong. Please try again.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                this.addMessage('Network error. Please check your connection.', 'error');
            } finally {
                this.isLoading = false;
                this.scrollToBottom();
            }
        },
        
        addMessage(content, role) {
            const container = this.$refs.chatMessages;
            if (!container) return;
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${role === 'user' ? 'text-right' : 'text-left'} mb-4`;
            
            const bubbleClass = role === 'user' 
                ? 'bg-gradient-to-r from-green-500 to-purple-600 text-white ml-auto' 
                : role === 'error' 
                    ? 'bg-red-100 text-red-700 border border-red-200'
                    : 'bg-gray-100 text-gray-900';
            
            const alignment = role === 'user' ? 'ml-auto' : 'mr-auto';
            
            // Escape HTML and handle line breaks
            const escapedContent = this.escapeHtml(content);
            const formattedContent = escapedContent.replace(/\n/g, '<br>');
            
            messageDiv.innerHTML = `
                <div class="inline-block max-w-[85%] ${alignment}">
                    <div class="rounded-2xl p-4 ${bubbleClass}">
                        <p class="whitespace-pre-wrap break-words ${role === 'user' ? 'text-white' : role === 'error' ? 'text-red-700' : 'text-gray-900'}">${formattedContent}</p>
                    </div>
                    <p class="text-xs text-gray-500 mt-1 ${role === 'user' ? 'text-right' : 'text-left'}">
                        ${new Date().toLocaleTimeString()}
                    </p>
                </div>
            `;
            
            container.appendChild(messageDiv);
            
            // Scroll to bottom after adding message
            this.$nextTick(() => {
                this.scrollToBottom();
            });
        },
        
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },
        
        scrollToBottom() {
            const container = this.$refs.chatMessages;
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }
        }
    }
}
</script>
@endsection