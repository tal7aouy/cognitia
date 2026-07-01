<?php

namespace App\Livewire\Documents;

use App\Actions\Documents\StoreDocumentAction;
use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.cognitia')]
#[Title('Upload Document')]
class Upload extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;

    public ?TemporaryUploadedFile $file = null;

    public string $title = '';

    public function save(StoreDocumentAction $store): void
    {
        $this->authorize('create', Document::class);

        $validated = $this->validate(StoreDocumentRequest::livewireRules());

        $document = $store->execute(
            auth()->user(),
            $this->file,
            $validated['title'] ?? null,
        );

        session()->flash('status', 'Document uploaded. Processing has started.');

        $this->redirectRoute('documents.show', $document, navigate: true);
    }

    public function render(): View
    {
        return view('livewire.documents.upload');
    }
}
