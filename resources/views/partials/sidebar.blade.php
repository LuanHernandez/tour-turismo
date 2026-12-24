<aside class="w-full bg-[#593E75] px-4 py-3 text-white md:w-[188px] md:shrink-0 md:py-7">
    <div class="flex items-center justify-between md:block">
        <a href="{{ route('dashboard') }}" aria-label="Voltar ao painel">
            <img src="{{ asset('images/coinpel.png') }}" alt="COINPEL"
                 class="w-20 brightness-0 invert md:mx-auto md:mb-8 md:w-24">
        </a>
        <details class="relative md:hidden">
            <summary class="cursor-pointer list-none rounded bg-white/15 px-4 py-2 text-sm [&::-webkit-details-marker]:hidden">
                Menu
            </summary>
            <div class="absolute top-full right-0 z-40 mt-2 w-48 rounded bg-[#593E75] p-2 shadow-lg">
                @include('partials.sidebar-links')
            </div>
        </details>
    </div>
    <div class="hidden md:block">
        @include('partials.sidebar-links')
    </div>
</aside>
