<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Services\Ai\ChatService;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.cognitia')]
class Show extends Component
{
    use AuthorizesRequests;

    public Conversation $conversation;

    public string $message = '';

    public function mount(Conversation $conversation): void
    {
        $this->authorize('view', $conversation);
        $this->conversation = $conversation->load(['messages', 'document']);
    }

    public function sendMessage(): void
    {
        $this->validate([
            'message' => ['required', 'string', 'min:1', 'max:10000'],
        ]);

        if ($this->conversation->document_id && ! $this->conversation->document?->isReady()) {
            $this->addError('message', 'Document is still processing.');

            return;
        }

        $this->dispatch('chat-stream', message: $this->message);
        $this->message = '';
    }

    public function startGeneralChat(ChatService $chat): void
    {
        $conversation = $chat->startConversation(auth()->user());

        $this->redirectRoute('chat.show', $conversation, navigate: true);
    }

    public function refreshMessages(): void
    {
        $this->conversation->load('messages');
    }

    public function render(): View
    {
        return view('livewire.chat.show', [
            'messages' => $this->conversation->messages()->orderBy('created_at')->get(),
        ]);
    }

    public function title(): string
    {
        return $this->conversation->title;
    }
}
