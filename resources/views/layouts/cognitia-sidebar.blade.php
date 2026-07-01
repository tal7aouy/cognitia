<aside class="hidden lg:flex w-64 flex-col border-r border-white/5 bg-slate-950/50 backdrop-blur-xl">
    <div class="px-6 py-6 border-b border-white/5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-violet-500 to-cyan-400 flex items-center justify-center shadow-lg shadow-violet-500/20">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <div>
                <p class="font-semibold text-white tracking-tight">Cognitia</p>
                <p class="text-xs text-slate-500">Document intelligence</p>
            </div>
        </a>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1">
        <a href="{{ route('dashboard') }}" wire:navigate class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('documents.upload') }}" wire:navigate class="nav-link {{ request()->routeIs('documents.upload') ? 'nav-link-active' : '' }}">
            Upload PDF
        </a>
        <a href="{{ route('chat.index') }}" wire:navigate class="nav-link {{ request()->routeIs('chat.*') ? 'nav-link-active' : '' }}">
            Conversations
        </a>
    </nav>

    <div class="px-4 py-4 border-t border-white/5">
        <a href="{{ route('chat.new') }}" wire:navigate class="btn-primary w-full justify-center">
            New chat
        </a>
    </div>
</aside>
