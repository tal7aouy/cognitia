<?php

namespace App\Agents;

use App\Agents\Concerns\UsesCognitiaChat;
use App\Models\Conversation;
use App\Models\User;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Messages\AssistantMessage;
use Laravel\Ai\Messages\UserMessage;
use Laravel\Ai\Promptable;

/**
 * The conversational RAG agent. Sends the question + RAG context + last 20 messages
 * to Claude and streams the answer back, forcing inline [Source N] citations.
 */
class DocumentAssistant implements Agent, Conversational
{
    use Promptable;
    use UsesCognitiaChat;

    public function __construct(
        public User $user,
        public ?Conversation $conversation = null,
        public string $ragContext = '',
    ) {}

    public function instructions(): string
    {
        return <<<'INSTRUCTIONS'
You are Cognitia, an expert document research assistant.

Answer using ONLY the provided document context when available. If the context does not contain enough information, say so clearly.

Rules:
- Be precise, helpful, and professional.
- Use markdown for structure when helpful.
- Cite sources inline as [Source N] matching the numbered context blocks.
- Never invent facts not supported by the context.
- Keep answers focused and actionable.
INSTRUCTIONS;
    }

    public function messages(): iterable
    {
        if (! $this->conversation) {
            return [];
        }

        return $this->conversation->messages()
            ->latest()
            ->limit(20)
            ->get()
            ->reverse()
            ->map(function ($message) {
                return match ($message->role->value) {
                    'assistant' => new AssistantMessage($message->content),
                    default => new UserMessage($message->content),
                };
            })
            ->all();
    }

    public function promptWithContext(string $question): string
    {
        if ($this->ragContext === '') {
            return $question;
        }

        return <<<PROMPT
Document context:
---
{$this->ragContext}
---

User question: {$question}
PROMPT;
    }
}
