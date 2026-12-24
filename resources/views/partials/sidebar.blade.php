@php
    $links = [
        'Painel' => ['dashboard', 'dashboard'],
        'Viagens' => ['trips.index', 'trips.*'],
        'Veículos' => ['vehicles.index', 'vehicles.*'],
        'Motoristas' => ['drivers.index', 'drivers.*'],
        'Usuários' => ['users.index', 'users.*'],
    ];
@endphp

<aside class="bg-[#593E75] p-6 text-white md:w-48 md:shrink-0">
    <img
        src="{{ asset('images/coinpel.png') }}"
        alt="COINPEL"
        class="mx-auto mb-8 w-24 brightness-0 invert"
    >

    <nav aria-label="Menu principal" class="grid grid-cols-2 gap-2 md:grid-cols-1">
        @foreach ($links as $label => [$route, $pattern])
            <a
                href="{{ route($route) }}"
                @class([
                    'rounded px-3 py-3 transition',
                    'bg-white/20 font-semibold' => request()->routeIs($pattern),
                    'hover:bg-white/10' => ! request()->routeIs($pattern),
                ])
                @if (request()->routeIs($pattern)) aria-current="page" @endif
            >
                {{ $label }}
            </a>
        @endforeach
    </nav>
</aside>