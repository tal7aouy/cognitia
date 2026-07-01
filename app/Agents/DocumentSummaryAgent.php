<?php

namespace App\Agents;

use App\Agents\Concerns\UsesCognitiaChat;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Generates a 2-3 sentence plain-language summary of an uploaded document.
 */
class DocumentSummaryAgent implements Agent
{
    use Promptable;
    use UsesCognitiaChat;

    public function instructions(): string
    {
        return 'You write concise, accurate document summaries in plain language.';
    }
}
