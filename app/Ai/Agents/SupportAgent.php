<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;   // ← Ye line important hai

use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Concerns\RemembersConversations;   // ya manually messages() method

class SupportAgent implements Agent, Conversational
{
    use Promptable, RemembersConversations;   // ← Ye trait add karo

    /**
     * Agent ke instructions (system prompt)
     */
    public function instructions(): string
    {
        return 'You are a friendly customer support agent powered by Raghav AI. 
            Be helpful, polite and answer in Hinglish and english. mix if needed.';
    }
    /**
     * Optional: Agar conversation memory chahiye toh ye method add kar sakte ho
     */
    public function messages(): iterable
    {
        return [];
    }
}
