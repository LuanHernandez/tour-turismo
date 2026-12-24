<div class="flex items-center gap-3">
    @if ($showNotifications ?? true)
    <button type="button" disabled aria-label="Notificações indisponíveis"
            title="Notificações ainda indisponíveis" class="p-2">
        <img src="{{ asset('images/figma/sino.svg') }}" alt="" class="h-[30px] w-[30px]">
    </button>
    @endif
    <details class="relative" data-profile-menu>
        <summary class="flex cursor-pointer list-none items-center gap-3 [&::-webkit-details-marker]:hidden">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#593E75] text-white">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <span>
                <strong class="block text-sm">{{ auth()->user()->name }}</strong>
                <span class="text-xs text-gray-500">Administrador</span>
            </span>
        </summary>
        <div class="absolute right-0 z-30 mt-2 grid w-36 gap-1.5">
            <a href="{{ route('users.index') }}" class="flex items-center gap-2 rounded bg-white px-3 py-2 text-sm shadow-sm hover:bg-gray-100">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/>
                </svg>
                Usuários
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2 rounded bg-white px-3 py-2 text-left text-sm shadow-sm hover:bg-gray-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M10 4H5v16h5M14 8l4 4-4 4M8 12h10"/>
                    </svg>
                    Sair
                </button>
            </form>
        </div>
    </details>
</div>
<script>
    (() => {
        const menu = document.querySelector('[data-profile-menu]');
        document.addEventListener('click', (event) => {
            if (!menu.contains(event.target)) menu.open = false;
        });
        menu.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                menu.open = false;
                menu.querySelector('summary').focus();
            }
        });
    })();
</script>
