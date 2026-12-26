<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Motoristas | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#f8f8f8] text-[#383838]">
    <div class="min-h-screen md:flex">
        @include('partials.sidebar')
        <main class="min-w-0 flex-1 p-4 md:p-6">
            <div class="mb-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('drivers.create') }}" data-driver-create
                   class="rounded bg-[#593E75] px-4 py-2 text-sm font-semibold text-white">+ Adicionar motorista</a>
                <form method="GET" action="{{ route('drivers.index') }}" class="contents">
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded bg-white px-5 py-2 text-sm font-semibold shadow-sm [&::-webkit-details-marker]:hidden">Filtrar</summary>
                        <div class="absolute z-20 mt-2 grid w-48 gap-2 rounded bg-white p-3 shadow-md">
                            <label for="category" class="text-sm">Categoria da CNH</label>
                            <select id="category" name="category" class="rounded border border-gray-300 p-2 text-sm">
                                <option value="">Todas</option>
                                @foreach (['A', 'B', 'C', 'D', 'E', 'AB', 'AC', 'AD', 'AE'] as $category)
                                    <option @selected(request('category') === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                            <label for="sort" class="text-sm">Nome</label>
                            <select id="sort" name="sort" class="rounded border border-gray-300 p-2 text-sm">
                                <option value="asc" @selected(request('sort', 'asc') === 'asc')>A–Z</option>
                                <option value="desc" @selected(request('sort') === 'desc')>Z–A</option>
                            </select>
                            <button class="rounded bg-[#593E75] p-2 text-sm text-white">Aplicar</button>
                        </div>
                    </details>
                    <div class="relative ml-auto min-w-0 flex-1 sm:max-w-xs">
                        <input name="q" type="search" value="{{ request('q') }}" placeholder="Pesquisar motorista"
                               aria-label="Pesquisar motorista" data-driver-search
                               class="w-full rounded border border-gray-200 bg-white py-2 pr-10 pl-3 text-sm shadow-sm">
                        <svg class="pointer-events-none absolute top-1/2 right-3 h-5 w-5 -translate-y-1/2 text-gray-500"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>
                        </svg>
                    </div>
                </form>
                @include('partials.profile-controls')
            </div>
            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
            @endif
            @if ($errors->any() && ! old('driver_drawer'))
                <div class="mb-4 rounded bg-red-100 p-3 text-red-800" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <div class="grid gap-5 md:grid-cols-2">
                @forelse ($drivers as $driver)
                    @php
                        $details = $driver->only(['id', 'name', 'email', 'registration_number', 'cpf', 'rg', 'cnh_number', 'cnh_category', 'phone', 'address', 'address_number', 'city', 'state', 'postal_code', 'address_complement', 'reference_point']);
                        $details['birth_date'] = $driver->birth_date?->format('Y-m-d');
                        $details['cnh_expires_at'] = $driver->cnh_expires_at?->format('Y-m-d');
                        $details['photo'] = $driver->photo_path ? route('drivers.photo', $driver) : null;
                        $details['photo_update'] = route('drivers.photo.update', $driver);
                        $details['update'] = route('drivers.update', $driver);
                        $details['delete'] = route('drivers.destroy', $driver);
                    @endphp
                    <article class="relative rounded bg-[#FFFFFF] shadow-[-6px_0_18px_rgba(0,0,0,0.12)]">
                        <button type="button" data-driver-profile data-driver="{{ json_encode($details) }}"
                                class="flex min-h-[118px] w-full items-center gap-6 px-5 pr-12 text-left lg:px-12">
                            @if ($driver->photo_path)
                                <img src="{{ route('drivers.photo', $driver) }}" alt="" class="h-[78px] w-[78px] shrink-0 rounded-full object-cover">
                            @else
                                <span class="flex h-[78px] w-[78px] shrink-0 items-center justify-center rounded-full bg-[#593E75] text-xl text-white">
                                    {{ mb_strtoupper(mb_substr($driver->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="min-w-0 break-words">
                                <strong class="block text-sm font-medium">{{ $driver->name }}</strong>
                                <span class="block text-sm text-gray-500">{{ $driver->email ?: 'E-mail não informado' }}</span>
                            </span>
                        </button>
                        <details class="absolute top-3 right-3" data-driver-menu>
                            <summary class="cursor-pointer list-none rounded px-2 py-1 font-bold tracking-widest [&::-webkit-details-marker]:hidden"
                                     aria-label="Opções de {{ $driver->name }}">•••</summary>
                            <div class="absolute right-0 z-20 mt-1 grid w-[161px] gap-1.5 whitespace-nowrap">
                                <a href="{{ route('drivers.edit', $driver) }}" data-driver-edit data-driver="{{ json_encode($details) }}"
                                   class="flex h-[35px] w-full items-center gap-2 rounded bg-white px-3 text-sm shadow-sm hover:bg-gray-100">
                                    <img src="{{ asset('images/figma/editar-icone.svg') }}" alt="" class="h-[18px] w-[18px]">
                                    Editar motorista
                                </a>
                                <form method="POST" action="{{ route('drivers.destroy', $driver) }}"
                                      onsubmit="return confirm('Excluir este motorista?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex h-[35px] w-full items-center gap-2 rounded bg-white px-3 text-left text-sm shadow-sm hover:bg-gray-100">
                                        @include('partials.user-action-icon', ['name' => 'delete']) Deletar motorista
                                    </button>
                                </form>
                            </div>
                        </details>
                    </article>
                @empty
                    <p class="text-sm text-gray-500">Nenhum motorista encontrado.</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $drivers->links() }}</div>
        </main>
    </div>
    @include('drivers.drawer')
    <script>
        const search = document.querySelector('[data-driver-search]');
        let timer;
        search.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => search.form.requestSubmit(), 700);
        });
        document.addEventListener('click', (event) => {
            document.querySelectorAll('[data-driver-menu][open]').forEach((menu) => {
                if (!menu.contains(event.target)) menu.open = false;
            });
        });
    </script>
</body>
</html>
