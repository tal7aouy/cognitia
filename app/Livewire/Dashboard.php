<?php

namespace App\Livewire;

use App\Enums\ProcessingStatus;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.cognitia')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public string $search = '';

    public function render(): View
    {
        $user = auth()->user();

        $documents = $user->documents()
            ->when($this->search, function ($query) {
                $query->where(function ($builder) {
                    $builder->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('original_filename', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->limit(6)
            ->get();

        $conversations = $user->conversations()
            ->with('document')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('livewire.dashboard', [
            'documents' => $documents,
            'conversations' => $conversations,
            'stats' => [
                'documents' => $user->documents()->count(),
                'ready' => $user->documents()->where('processing_status', ProcessingStatus::Completed)->count(),
                'conversations' => $user->conversations()->count(),
            ],
        ]);
    }
}
