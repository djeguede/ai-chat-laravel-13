<div>
    <div class="flex flex-col h-screen bg-zinc-950 text-white">
        <!-- Header -->
        <div class="border-b border-zinc-800 bg-zinc-900 py-4 px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-2xl flex items-center justify-center text-white font-bold text-xl">
                    ✨
                </div>
                <div>
                    <h1 class="text-2xl font-semibold">Raghav AI Assistant</h1>
                    <p class="text-xs text-zinc-500">
                        Powered by Raghav • Llama 3.3 70B Versatile
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <button wire:click="clearChat" class="px-4 py-2 hover:bg-zinc-800 rounded-xl transition">New Chat</button>
            </div>
        </div>

        <!-- Chat Messages Area -->
        <div class="flex-1 overflow-y-auto p-6 space-y-8" id="chat-container">
            @forelse($messages as $msg)
            <div class="{{ $msg['role'] === 'user' ? 'flex justify-end' : 'flex justify-start' }}">
                <div class="{{ $msg['role'] === 'user' 
                    ? 'bg-violet-600 text-white max-w-[70%] rounded-3xl rounded-tr-none px-5 py-3' 
                    : 'bg-zinc-800 max-w-[70%] rounded-3xl rounded-tl-none px-5 py-3' }}">
                    <p class="leading-relaxed whitespace-pre-wrap">{{ $msg['content'] }}</p>
                </div>
            </div>
            @empty
            <div class="h-full flex flex-col items-center justify-center text-center">
                <div class="text-7xl mb-6 opacity-50">🤖</div>
                <h2 class="text-3xl font-medium mb-2">Hello! How can I help you today?</h2>
                <p class="text-zinc-400 max-w-md">Ask me anything – support, coding help, ideas, or anything else</p>
            </div>
            @endforelse

            @if($isThinking)
            <div class="flex justify-start">
                <div class="bg-zinc-800 rounded-3xl rounded-tl-none px-5 py-3 flex items-center gap-3">
                    <div class="flex gap-1">
                        <div class="w-2 h-2 bg-zinc-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-zinc-400 rounded-full animate-bounce delay-150"></div>
                        <div class="w-2 h-2 bg-zinc-400 rounded-full animate-bounce delay-300"></div>
                    </div>
                    <span class="text-zinc-400 text-sm">Thinking...</span>
                </div>
            </div>
            @endif
        </div>

        <!-- Input Area -->
        <div class="border-t border-zinc-800 bg-zinc-900 p-6">
            <form wire:submit="sendMessage" class="max-w-4xl mx-auto">
                <div class="relative">
                    <textarea
                        wire:model="message"
                        rows="1"
                        placeholder="Type your message here..."
                        class="w-full bg-zinc-800 border border-zinc-700 focus:border-violet-500 rounded-3xl px-6 py-5 pr-24 resize-none text-base focus:outline-none"
                        onkeydown="if(event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); @this.sendMessage() }"></textarea>

                    <button
                        type="submit"
                        class="absolute bottom-3 right-3 bg-violet-600 hover:bg-violet-700 transition px-8 py-3 rounded-2xl font-medium flex items-center gap-2">
                        <span>Send</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.874L5.999 12zm0 0h7.07" />
                        </svg>
                    </button>
                </div>
                <p class="text-center text-[10px] text-zinc-500 mt-3">AI may sometimes make mistakes • Verify important information</p>
            </form>
        </div>
    </div>

    <script>
        window.addEventListener('livewire:navigated', () => {
            window.scrollToBottom = () => {
                const chat = document.getElementById('chat-container');
                if (chat) chat.scrollTop = chat.scrollHeight;
            }
        });
    </script>
</div>