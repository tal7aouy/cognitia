<?php

namespace App\Livewire\Chat;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cognitia')]
#[Title('Conversations')]
class Index extends Component
{
    public string $search = '';

    public function render(): View
    {
        $conversations = auth()->user()
            ->conversations()
            ->with('document')
            ->when($this->search, fn ($query) => $query->where('title', 'like', '%'.$this->search.'%'))
            ->latest('updated_at')
            ->paginate(12);

        return view('livewire.chat.index', compact('conversations'));
    }
}
