<div class="flex h-screen bg-zinc-950 text-white">

    <!-- SIDEBAR -->
    <div class="w-80 bg-zinc-900 border-r border-zinc-800 flex flex-col transition-all duration-300"
        style="width: {{ $showSidebar ? '320px' : '0px' }}; overflow: hidden;">

        <div class="p-4 border-b border-zinc-800 flex justify-between items-center">
            <!-- logo image -->
            <img src="https://cdn-icons-png.flaticon.com/128/8943/8943377.png" alt="" width="40px">
            

            <button wire:click="clearChat"
                class="text-xs px-2 py-1 bg-violet-600 rounded">
                + New
            </button>
        </div>

        <div class="flex-1 overflow-y-auto">
            @forelse($conversations as $chat)
            <div wire:click="loadConversation('{{ $chat['id'] }}')"
                class="p-3 border-b border-zinc-800 hover:bg-zinc-800 cursor-pointer">

                <p class="text-sm truncate">
                    {{ $chat['title'] }}
                </p>

                <p class="text-[10px] text-zinc-500">
                    {{ $chat['updated_at'] }}
                </p>
            </div>
            @empty
            <div class="p-4 text-zinc-500 text-sm">
                No chats yet
            </div>
            @endforelse
        </div>
    </div>

    <!-- MAIN AREA -->
    <div class="flex flex-col flex-1">

        <!-- HEADER -->
        <div class="border-b border-zinc-800 bg-zinc-900 py-4 px-6 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <button wire:click="toggleSidebar"
                    class="px-3 py-1 bg-zinc-800 rounded">
                    ☰
                </button>

                <div>
                    <h1 class="text-xl font-semibold">Raghav AI Assistant</h1>
                    <p class="text-xs text-zinc-500">
                        Powered by Groq AI • Llama 3.3 70B
                    </p>
                </div>
            </div>

            <button wire:click="clearChat"
                class="px-4 py-2 bg-zinc-800 rounded-xl hover:bg-zinc-700">
                New Chat
            </button>
        </div>

        <!-- CHAT AREA -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6" id="chat-container">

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
                <div class="bg-zinc-800 px-5 py-3 rounded-3xl rounded-tl-none">
                    Thinking...
                </div>
            </div>
            @endif

        </div>

        <!-- INPUT -->
        <div class="border-t border-zinc-800 bg-zinc-900 p-4">

            <form wire:submit.prevent="sendMessage" class="max-w-4xl mx-auto">
                <div class="relative">
                    <textarea
                        wire:model.defer="message"
                        wire:keydown.enter.prevent="sendMessage"
                        rows="1"
                        placeholder="Type your message..."
                        class="w-full bg-zinc-800 border border-zinc-700 focus:border-violet-500 rounded-3xl px-6 py-5 pr-24 resize-none text-base focus:outline-none"></textarea>

                    <button
                        type="submit"
                        class="absolute bottom-3 right-3 bg-violet-600 hover:bg-violet-700 transition px-8 py-3 rounded-2xl font-medium flex items-center gap-2">
                        <span>Send</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.874L5.999 12zm0 0h7.07" />
                        </svg>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

<!-- SCROLL SCRIPT -->
<script>
    window.addEventListener('livewire:navigated', () => {
        window.scrollToBottom = () => {
            const chat = document.getElementById('chat-container');
            if (chat) chat.scrollTop = chat.scrollHeight;
        }
    });
</script>