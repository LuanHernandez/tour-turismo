@if ($name === 'edit')
    <img src="{{ asset('images/figma/editar-icone.svg') }}" alt="" class="h-[18px] w-[18px] shrink-0">
@elseif ($name === 'delete')
    <img src="{{ asset('images/figma/lixeira-menu.svg') }}" alt="" class="h-[18px] w-[18px] shrink-0 object-contain">
@else
@php
    $paths = match ($name) {
        'edit' => ['M12 20h9', 'M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z'],
        'block' => ['M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z', 'M5.6 18.4 18.4 5.6'],
        default => [],
    };
@endphp
<svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @foreach ($paths as $path)
        <path d="{{ $path }}"/>
    @endforeach
</svg>
@endif
