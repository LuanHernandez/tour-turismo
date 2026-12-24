@if ($name === 'edit')
    <img src="{{ asset('images/figma/editar-icone.svg') }}" alt="" class="h-[18px] w-[18px] shrink-0">
@else
@php
    $paths = match ($name) {
        'edit' => ['M12 20h9', 'M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4z'],
        'block' => ['M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z', 'M5.6 18.4 18.4 5.6'],
        'delete' => ['M3 6h18', 'M9 6V3h6v3', 'M6 6l1 15h10l1-15', 'M10 10v7', 'M14 10v7'],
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
