<nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 border-t border-white/10 bg-slate-950/90 backdrop-blur-xl">
    <div class="grid grid-cols-3 gap-1 px-2 py-2">
        <a href="{{ route('dashboard') }}" wire:navigate class="flex flex-col items-center rounded-lg py-2 text-xs {{ request()->routeIs('dashboard') ? 'text-violet-300' : 'text-slate-500' }}">
            <span>Home</span>
        </a>
        <a href="{{ route('documents.upload') }}" wire:navigate class="flex flex-col items-center rounded-lg py-2 text-xs {{ request()->routeIs('documents.*') ? 'text-violet-300' : 'text-slate-500' }}">
            <span>Upload</span>
        </a>
        <a href="{{ route('chat.index') }}" wire:navigate class="flex flex-col items-center rounded-lg py-2 text-xs {{ request()->routeIs('chat.*') ? 'text-violet-300' : 'text-slate-500' }}">
            <span>Chat</span>
        </a>
    </div>
</nav>
