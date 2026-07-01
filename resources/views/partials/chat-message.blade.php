@php
    $isUser = $message->role->value === 'user';
@endphp

<div class="flex {{ $isUser ? 'justify-end' : 'justify-start' }}">
    <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm shadow-lg {{ $isUser ? 'rounded-br-md bg-violet-600/80 text-white' : 'rounded-bl-md border border-white/10 bg-white/5 text-slate-100' }}">
        @if ($isUser)
            <p class="whitespace-pre-wrap">{{ $message->content }}</p>
        @else
            <div class="prose-chat">{!! str($message->content)->markdown() !!}</div>

            @if (! empty($message->citations))
                <div class="mt-4 border-t border-white/10 pt-3">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Sources</p>
                    <div class="space-y-2">
                        @foreach ($message->citations as $citation)
                            <div class="rounded-lg bg-black/20 px-3 py-2 text-xs text-slate-300">
                                <span class="font-medium text-violet-300">[{{ $loop->iteration }}]</span>
                                {{ $citation['document_title'] ?? 'Document' }}
                                · chunk {{ ($citation['chunk_index'] ?? 0) + 1 }}
                                <p class="mt-1 text-slate-400">{{ $citation['excerpt'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>
