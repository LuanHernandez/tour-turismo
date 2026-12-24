@php
    $links = [
        'Clientes' => [null, null, 'clientes.svg'],
        'Motoristas' => ['drivers.index', 'drivers.*', 'motoristas.svg'],
        'Estatísticas' => [null, null, 'estatisticas.svg'],
        'Veículos' => ['vehicles.index', 'vehicles.*', 'veiculos.svg'],
        'Viagens' => ['trips.index', 'trips.*', 'viagens.svg'],
        'Contratos' => [null, null, 'contratos.svg'],
        'Pacotes' => [null, null, 'pacotes.svg'],
    ];
@endphp

<aside class="bg-[#593E75] px-4 py-7 text-white md:w-[188px] md:shrink-0">
    <a href="{{ route('dashboard') }}" aria-label="Voltar ao painel">
        <img src="{{ asset('images/coinpel.png') }}" alt="COINPEL"
             class="mx-auto mb-8 w-24 brightness-0 invert">
    </a>

    <nav aria-label="Menu principal" class="grid grid-cols-2 gap-2 md:grid-cols-1 md:gap-5">
        @foreach ($links as $label => [$route, $pattern, $image])
            @php
                $active = $pattern && request()->routeIs($pattern);
            @endphp
            @if ($route)
                <a href="{{ route($route) }}" aria-label="{{ $label }}"
                   @if ($active) aria-current="page" @endif
                   @class(['flex min-h-12 items-center rounded px-1', 'bg-white/20' => $active, 'hover:bg-white/10' => ! $active])>
            @else
                <span aria-label="{{ $label }}" aria-disabled="true" title="Disponível futuramente"
                      class="flex min-h-12 items-center px-1">
            @endif
                <img src="{{ asset('images/figma/'.$image) }}" alt="" class="block h-auto max-w-full">
            @if ($route)
                </a>
            @else
                </span>
            @endif
        @endforeach
    </nav>
</aside>
