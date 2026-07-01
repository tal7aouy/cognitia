<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Conversations</h1>
            <p class="mt-1 text-slate-400">Continue past chats or start a new one from any document.</p>
        </div>
    </div>

    <div class="glass-card p-4">
        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Search conversations..." class="input-field" />
    </div>

    <div class="grid gap-3">
        @forelse ($conversations as $conversation)
            <a href="{{ route('chat.show', $conversation) }}" wire:navigate class="glass-card block p-5 transition hover:bg-white/10">
                <div class="flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-white">{{ $conversation->title }}</p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $conversation->document?->title ?? 'Knowledge base (all documents)' }}
                            · {{ $conversation->updated_at->diffForHumans() }}
                        </p>
                    </div>
                    <svg class="h-5 w-5 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
        @empty
            <div class="glass-card p-10 text-center text-slate-400">
                <p>No conversations found.</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $conversations->links() }}
    </div>
</div>
