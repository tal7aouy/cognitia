<?php

namespace App\Livewire\Documents;

use App\Jobs\ProcessDocumentJob;
use App\Models\Document;
use App\Services\Ai\ChatService;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cognitia')]
class Show extends Component
{
    use AuthorizesRequests;

    public Document $document;

    public function mount(Document $document): void
    {
        $this->authorize('view', $document);
        $this->document = $document->loadCount('chunks');
    }

    public function processNow(): void
    {
        $this->authorize('view', $this->document);

        ProcessDocumentJob::dispatchSync($this->document->fresh());

        $this->document = $this->document->fresh()->loadCount('chunks');

        session()->flash('status', $this->document->isReady()
            ? 'Document is ready for chat.'
            : 'Processing finished with errors — see details below.');
    }

    public function startChat(ChatService $chat): void
    {
        if (! $this->document->fresh()->isReady()) {
            session()->flash('status', 'Document is still processing. Please wait until status is Ready.');

            return;
        }

        $conversation = $chat->startConversation(
            auth()->user(),
            documentId: $this->document->id,
            title: 'Chat: '.$this->document->title,
        );

        $this->redirectRoute('chat.show', $conversation, navigate: true);
    }

    public function deleteDocument(): void
    {
        $this->authorize('delete', $this->document);

        $this->document->delete();

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render(): View
    {
        return view('livewire.documents.show', [
            'document' => $this->document->fresh(),
        ]);
    }

    public function title(): string
    {
        return $this->document->title;
    }
}
