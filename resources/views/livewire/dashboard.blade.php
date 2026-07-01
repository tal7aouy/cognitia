<div class="space-y-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Dashboard</h1>
            <p class="mt-1 text-slate-400">Upload PDFs, search your library, and chat with your documents.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('documents.upload') }}" wire:navigate class="btn-primary">Upload PDF</a>
            <a href="{{ route('chat.index') }}" wire:navigate class="btn-secondary">View chats</a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="glass-card p-5">
            <p class="text-sm text-slate-400">Documents</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ $stats['documents'] }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-sm text-slate-400">Ready for chat</p>
            <p class="mt-2 text-3xl font-bold text-emerald-300">{{ $stats['ready'] }}</p>
        </div>
        <div class="glass-card p-5">
            <p class="text-sm text-slate-400">Conversations</p>
            <p class="mt-2 text-3xl font-bold text-cyan-300">{{ $stats['conversations'] }}</p>
        </div>
    </div>

    <div class="glass-card p-4">
        <label class="sr-only" for="search">Search documents</label>
        <input
            id="search"
            wire:model.live.debounce.300ms="search"
            type="search"
            placeholder="Search documents..."
            class="input-field"
        />
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <section>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Recent documents</h2>
                <a href="{{ route('documents.upload') }}" wire:navigate class="text-sm text-violet-300 hover:text-violet-200">Upload</a>
            </div>

            <div class="space-y-3">
                @forelse ($documents as $document)
                    <a href="{{ route('documents.show', $document) }}" wire:navigate class="glass-card block p-4 transition hover:bg-white/10">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate font-medium text-white">{{ $document->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $document->original_filename }} · {{ $document->formattedSize() }}</p>
                            </div>
                            <x-processing-badge :status="$document->processing_status" />
                        </div>
                    </a>
                @empty
                    <div class="glass-card p-8 text-center text-slate-400">
                        <p>No documents yet.</p>
                        <a href="{{ route('documents.upload') }}" wire:navigate class="mt-3 inline-block text-violet-300">Upload your first PDF</a>
                    </div>
                @endforelse
            </div>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Recent conversations</h2>
                <a href="{{ route('chat.index') }}" wire:navigate class="text-sm text-violet-300 hover:text-violet-200">View all</a>
            </div>

            <div class="space-y-3">
                @forelse ($conversations as $conversation)
                    <a href="{{ route('chat.show', $conversation) }}" wire:navigate class="glass-card block p-4 transition hover:bg-white/10">
                        <p class="font-medium text-white">{{ $conversation->title }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $conversation->document?->title ?? 'All documents' }} · {{ $conversation->updated_at->diffForHumans() }}
                        </p>
                    </a>
                @empty
                    <div class="glass-card p-8 text-center text-slate-400">
                        <p>No conversations yet.</p>
                        <p class="mt-2 text-sm">Open a document and start chatting.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
