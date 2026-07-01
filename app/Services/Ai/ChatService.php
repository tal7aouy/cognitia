<?php

namespace App\Services\Ai;

use App\Agents\ConversationTitleAgent;
use App\Agents\DocumentAssistant;
use App\DTOs\RagContext;
use App\Enums\MessageRole;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Laravel\Ai\Responses\StreamableAgentResponse;

/**
 * Starts conversations, streams AI replies via DocumentAssistant,
 * persists user + assistant messages (with citations JSON), and auto-generates titles.
 */
class ChatService
{
    public function __construct(
        protected RetrievalService $retrieval,
    ) {}

    public function startConversation(User $user, ?int $documentId = null, ?string $title = null): Conversation
    {
        return Conversation::create([
            'user_id' => $user->id,
            'document_id' => $documentId,
            'title' => $title ?? 'New conversation',
        ]);
    }

    public function prepareUserMessage(Conversation $conversation, string $content): Message
    {
        return Message::create([
            'conversation_id' => $conversation->id,
            'role' => MessageRole::User,
            'content' => $content,
        ]);
    }

    public function streamReply(Conversation $conversation, User $user, string $question): StreamableAgentResponse
    {
        $rag = $this->retrieval->buildContext(
            $question,
            documentId: $conversation->document_id,
            userId: $user->id,
        );

        $agent = new DocumentAssistant(
            user: $user,
            conversation: $conversation->load('messages'),
            ragContext: $rag->context,
        );

        return $agent
            ->stream($agent->promptWithContext($question))
            ->then(function ($response) use ($conversation, $rag, $question) {
                Message::create([
                    'conversation_id' => $conversation->id,
                    'role' => MessageRole::User,
                    'content' => $question,
                ]);

                Message::create([
                    'conversation_id' => $conversation->id,
                    'role' => MessageRole::Assistant,
                    'content' => $response->text ?? '',
                    'citations' => $rag->citationsArray(),
                ]);

                $conversation->touch();

                $this->maybeGenerateTitle($conversation->fresh());
            });
    }

    protected function maybeGenerateTitle(Conversation $conversation): void
    {
        if ($conversation->messages()->count() > 2 || $conversation->title !== 'New conversation') {
            return;
        }

        $firstMessage = $conversation->messages()->where('role', MessageRole::User)->value('content');

        if (! $firstMessage) {
            return;
        }

        $title = (new ConversationTitleAgent)
            ->prompt($firstMessage)
            ->text;

        $conversation->update([
            'title' => str($title)->trim()->limit(80)->value(),
        ]);
    }
}
