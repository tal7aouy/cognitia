<div class="mx-auto max-w-4xl space-y-6" @if(! in_array($document->processing_status->value, ['completed', 'failed'])) wire:poll.5s @endif>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $document->title }}</h1>
            <p class="mt-1 text-sm text-slate-400">{{ $document->original_filename }} · {{ $document->formattedSize() }}</p>
        </div>
        <x-processing-badge :status="$document->processing_status" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <section class="glass-card p-6">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Summary</h2>
                @if ($document->summary)
                    <p class="mt-3 text-slate-200 leading-relaxed">{{ $document->summary }}</p>
                @elseif ($document->processing_status->value === 'processing')
                    <div class="mt-4 space-y-2">
                        <div class="skeleton h-4 w-full"></div>
                        <div class="skeleton h-4 w-5/6"></div>
                        <div class="skeleton h-4 w-2/3"></div>
                    </div>
                @else
                    <p class="mt-3 text-slate-500">Summary will appear after processing completes.</p>
                @endif
            </section>

            @if ($document->processing_status->value === 'pending')
                <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-100">
                    <p class="font-medium text-amber-200">Waiting to process</p>
                    <p class="mt-2 text-amber-100/90">
                        PDF text extraction and embeddings run in a background job. If you use <code class="rounded bg-black/20 px-1">QUEUE_CONNECTION=database</code>, start a worker:
                        <code class="mt-1 block rounded bg-black/20 px-2 py-1 text-xs">php artisan queue:work</code>
                        Or click <strong>Process now</strong> below to run it immediately.
                    </p>
                    <button type="button" wire:click="processNow" wire:loading.attr="disabled" wire:target="processNow" class="btn-primary mt-4">
                        <span wire:loading.remove wire:target="processNow">Process now</span>
                        <span wire:loading wire:target="processNow">Processing…</span>
                    </button>
                </div>
            @endif

            @if ($document->processing_status->value === 'failed')
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                    <p class="font-medium">Processing failed</p>
                    <p class="mt-2">{{ $document->processing_error }}</p>
                    @if (str_contains(strtolower($document->processing_error ?? ''), 'rate') || str_contains(strtolower($document->processing_error ?? ''), '429') || str_contains(strtolower($document->processing_error ?? ''), 'quota'))
                        <p class="mt-3 text-rose-100/80">
                            An AI provider rate or quota limit was hit (chat: {{ config('cognitia.chat_provider') }}, embeddings: {{ config('cognitia.embedding_provider') }}).
                            Wait a few minutes, verify API keys and billing, then click Retry.
                        </p>
                    @endif
                    <button type="button" wire:click="processNow" wire:loading.attr="disabled" wire:target="processNow" class="btn-secondary mt-4">
                        <span wire:loading.remove wire:target="processNow">Retry processing</span>
                        <span wire:loading wire:target="processNow">Processing…</span>
                    </button>
                </div>
            @elseif ($document->processing_error && $document->isReady())
                <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-100">
                    Document is ready for chat. Summary could not be generated: {{ $document->processing_error }}
                </div>
            @endif

            @if ($document->tags)
                <section class="glass-card p-6">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Tags</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($document->tags as $tag)
                            <span class="rounded-full bg-white/5 px-3 py-1 text-xs text-slate-300 ring-1 ring-white/10">{{ $tag }}</span>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-4">
            <div class="glass-card p-5 space-y-4">
                <div>
                    <p class="text-xs text-slate-500">Chunks indexed</p>
                    <p class="text-2xl font-bold text-white">{{ $document->chunks_count }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Processed</p>
                    <p class="text-sm text-slate-300">{{ $document->processed_at?->diffForHumans() ?? '—' }}</p>
                </div>

                <button
                    wire:click="startChat"
                    @disabled(! $document->isReady())
                    class="btn-primary w-full justify-center"
                >
                    Chat with document
                </button>

                <button wire:click="deleteDocument" wire:confirm="Delete this document permanently?" class="btn-secondary w-full justify-center text-rose-300">
                    Delete
                </button>
            </div>
        </aside>
    </div>
</div>
