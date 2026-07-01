<?php

namespace App\Agents;

use App\Agents\Concerns\UsesCognitiaChat;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Auto-titles a conversation from the first user message (max 6 words).
 */
class ConversationTitleAgent implements Agent
{
    use Promptable;
    use UsesCognitiaChat;

    public function instructions(): string
    {
        return 'Generate a short conversation title (max 6 words). Return only the title, no quotes.';
    }
}
