<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Upload document</h1>
        <p class="mt-1 text-slate-400">PDF files are parsed, chunked, and embedded for semantic search.</p>
    </div>

    <form wire:submit.prevent="save" class="glass-card p-6 space-y-6">
        <div
            x-data="{ dragging: false }"
            x-on:dragover.prevent="dragging = true"
            x-on:dragleave.prevent="dragging = false"
            x-on:drop.prevent="
                dragging = false;
                if ($event.dataTransfer.files.length) {
                    $wire.upload('file', $event.dataTransfer.files[0]);
                }
            "
            :class="dragging ? 'border-violet-400 bg-violet-500/10' : 'border-white/15 bg-white/[0.02]'"
            class="relative rounded-2xl border-2 border-dashed p-10 text-center transition"
        >
            <input
                type="file"
                wire:model="file"
                x-ref="browse"
                accept=".pdf,application/pdf"
                class="absolute inset-0 z-10 h-full w-full cursor-pointer opacity-0"
            />

            <div class="pointer-events-none" aria-hidden="true">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/20 text-violet-300">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </div>

                <p class="mt-4 text-sm font-medium text-white">Drag & drop your PDF here</p>
                <p class="mt-1 text-xs text-slate-500">or click to browse · max {{ number_format(config('cognitia.max_upload_size_kb') / 1024, 0) }} MB</p>

                <div wire:loading wire:target="file" class="mt-4 text-sm text-violet-300">
                    Uploading to server...
                </div>

                @if ($file)
                    <p class="mt-4 text-sm text-emerald-300" wire:loading.remove wire:target="file">
                        Selected: {{ $file->getClientOriginalName() }}
                    </p>
                @endif
            </div>

            @error('file')
                <p class="mt-3 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title" class="mb-2 block text-sm font-medium text-slate-300">Title (optional)</label>
            <input id="title" wire:model="title" type="text" class="input-field" placeholder="Quarterly report" />
            @error('title') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" wire:navigate class="btn-secondary">Cancel</a>
            <button
                type="submit"
                wire:key="doc-upload-submit-{{ $file ? '1' : '0' }}"
                class="btn-primary"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                <span wire:loading.remove.block wire:target="save">
                    Process document
                </span>
                <span wire:loading.block wire:target="save">
                    Processing…
                </span>
            </button>
        </div>

        @unless ($file)
            <p class="text-center text-xs text-amber-200/90">
                After you choose a PDF, wait until you see <strong class="font-medium text-emerald-300">Selected: …</strong> before clicking Process document (Livewire uploads the file first).
            </p>
        @endunless
    </form>
</div>
