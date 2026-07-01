<div
    class="flex h-[calc(100vh-8rem)] flex-col"
    x-data="chatStream({ streamUrl: @js(route('chat.stream', $conversation)) })"
    @chat-stream.window="send($event.detail.message)"
>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-white">{{ $conversation->title }}</h1>
            @if ($conversation->document)
                <p class="text-sm text-slate-500">Grounded in: {{ $conversation->document->title }}</p>
            @endif
        </div>
        <a href="{{ route('chat.index') }}" wire:navigate class="btn-secondary text-sm">All chats</a>
    </div>

    <div class="glass-card flex min-h-0 flex-1 flex-col overflow-hidden">
        <div x-ref="messages" class="flex-1 space-y-4 overflow-y-auto p-4 sm:p-6">
            @forelse ($messages as $message)
                @include('partials.chat-message', ['message' => $message])
            @empty
                <div class="flex h-full items-center justify-center text-center text-slate-500">
                    <div>
                        <p class="text-lg font-medium text-slate-300">Ask anything about your documents</p>
                        <p class="mt-2 text-sm">Answers include citations from relevant passages.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <form wire:submit="sendMessage" class="border-t border-white/10 bg-slate-950/40 p-4">
            <div class="flex gap-3">
                <textarea
                    wire:model="message"
                    rows="2"
                    placeholder="Ask a question..."
                    class="input-field resize-none"
                    :disabled="sending"
                ></textarea>
                <button type="submit" class="btn-primary shrink-0 self-end" :disabled="sending || ! $wire.message?.trim()">
                    <span x-show="!sending">Send</span>
                    <span x-show="sending">...</span>
                </button>
            </div>
            @error('message')
                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </form>
    </div>
</div>
