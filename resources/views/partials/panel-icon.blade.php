@if ($name === 'close')
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="1.2" stroke-linecap="round" aria-hidden="true">
        <path d="m6 6 12 12M18 6 6 18"/>
    </svg>
@elseif ($name === 'delete')
    <img src="{{ asset('images/figma/lixeira-painel.png') }}" alt="" class="h-[29px] w-8 object-contain">
@endif
