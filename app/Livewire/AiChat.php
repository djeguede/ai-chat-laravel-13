<?php

namespace App\Livewire;

use Livewire\Component;
use App\Ai\Agents\SupportAgent;
use Illuminate\Support\Str;

class AiChat extends Component
{
    public $message = '';
    public $messages = [];
    public $conversationId;
    public $isThinking = false;

    public $conversations = [];
    public $showSidebar = true;

    public function mount()
    {
        $this->conversationId = session('ai_conversation_id', (string) Str::uuid());
        session(['ai_conversation_id' => $this->conversationId]);

        $this->loadConversations();
    }

    // public function sendMessage()
    // {
    //     // dd($this->message);
    //     if (!trim($this->message)) return;

    //     $userMessage = trim(preg_replace('/\s+/', ' ', $this->message));

    //     $this->messages[] = [
    //         'role' => 'user',
    //         'content' => $userMessage
    //     ];

    //     // $this->message = '';
    //     $this->isThinking = true;

    //     $this->js('window.scrollToBottom()');

    //     try {
    //         $agent = new SupportAgent();
    //         $response = $agent->prompt($userMessage);

    //         $cleanResponse = trim(
    //             preg_replace('/^\s+|\s+$/m', '', (string) $response)
    //         );

    //         $this->messages[] = [
    //             'role' => 'assistant',
    //             'content' => $cleanResponse
    //         ];
    //     } catch (\Exception $e) {
    //         $this->messages[] = [
    //             'role' => 'assistant',
    //             'content' => 'AI connection failed. Please check API key or model.'
    //         ];
    //     }

    //     $this->isThinking = false;

    //     $this->saveConversation();
    // }
    public function sendMessage()
    {
        if (empty(trim($this->message))) {
            return;
        }

        $userMessage = trim($this->message);
        $this->messages[] = ['role' => 'user', 'content' => $userMessage];

        $this->isThinking = true;
        $this->message = '';

        $this->js('window.scrollToBottom()');

        try {
            $agent = new SupportAgent();
            $response = $agent->prompt($userMessage);

            $this->messages[] = [
                'role' => 'assistant',
                'content' => (string) $response
            ];
        } catch (\Exception $e) {
            $this->messages[] = [
                'role' => 'assistant',
                'content' => 'Sorry, AI se connect nahi ho pa raha. Please check API key aur model.'
            ];
        }

        $this->isThinking = false;
        $this->saveConversation();
    }

    public function clearChat()
    {
        $this->messages = [];
        $this->conversationId = (string) Str::uuid();
    }

    public function loadConversations()
    {
        $this->conversations = session('ai_conversations', []);
    }

    public function saveConversation()
    {
        if (empty($this->messages)) return;

        $this->conversations[$this->conversationId] = [
            'id' => $this->conversationId,
            'title' => $this->messages[0]['content'] ?? 'New Chat',
            'messages' => $this->messages,
            'updated_at' => now()->toDateTimeString(),
        ];

        session(['ai_conversations' => $this->conversations]);
    }

    public function loadConversation($id)
    {
        if (!isset($this->conversations[$id])) return;

        $this->conversationId = $id;
        $this->messages = $this->conversations[$id]['messages'] ?? [];
    }

    public function toggleSidebar()
    {
        $this->showSidebar = !$this->showSidebar;
    }

    public function render()
    {
        return view('livewire.ai-chat');
    }
}
