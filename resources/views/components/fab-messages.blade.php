@auth
    {{-- Afficher UNIQUEMENT sur le dashboard --}}
    @if (request()->routeIs('dashboard'))
        <a href="{{ route('messages.index') }}"
        class="fixed z-50 bottom-5 left-5 w-14 h-14 rounded-full bg-indigo-600 text-white shadow-lg
                flex items-center justify-center hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-400"
        aria-label="Messages">
        {{-- Icône "message" (SVG) --}}
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M7 8h10M7 12h6m-8 8l4-4h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14z"/>
        </svg>

        {{-- Petit point rouge si messages non lus (optionnel) --}}
        @php
        $hasUnread = false;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('messages')) {
                $hasUnread = \App\Models\Message::where('receiver_id', auth()->id())
                            ->whereNull('read_at')->exists();
            }
            } catch (\Throwable $e) { $hasUnread = false; }
        @endphp
        @if($hasUnread)
            <span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-red-500"></span>
        @endif
        </a>
    @endif
@endauth