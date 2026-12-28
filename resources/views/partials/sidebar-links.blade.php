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
<nav aria-label="Menu principal" class="grid gap-1 md:gap-5">
    @foreach ($links as $label => [$route, $pattern, $image])
        @php $active = $pattern && request()->routeIs($pattern); @endphp
        @if ($route)
            <a href="{{ route($route) }}" aria-label="{{ $label }}"
               @if ($active) aria-current="page" @endif
               @class(['flex min-h-10 items-center rounded px-1 md:min-h-12', 'bg-white/20' => $active, 'hover:bg-white/10' => ! $active])>
        @else
            <span aria-label="{{ $label }}" aria-disabled="true" title="Disponível futuramente"
                  class="flex min-h-10 items-center px-1 md:min-h-12">
        @endif
        @php
            $displayImage = $image === 'viagens.svg' && request()->routeIs('users.*')
                ? 'viagens-usuarios.svg'
                : $image;
        @endphp
        <img src="{{ asset('images/figma/'.$displayImage) }}" alt="" class="block h-auto max-w-full">
        @if ($route)
            </a>
        @else
            </span>
        @endif
    @endforeach
</nav>
