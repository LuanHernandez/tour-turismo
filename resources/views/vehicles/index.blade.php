<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veículos | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#f8f8f8] text-[#383838]">
    <div class="min-h-screen md:flex">
        @include('partials.sidebar')
        <main class="min-w-0 flex-1 p-4 md:p-6">
            <div class="mb-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('vehicles.create') }}" data-vehicle-create
                   class="rounded bg-[#593E75] px-4 py-2 text-sm font-semibold text-white">+ Adicionar veículo</a>
                <details class="relative">
                    <summary class="cursor-pointer list-none rounded bg-white px-5 py-2 text-sm font-semibold shadow-sm [&::-webkit-details-marker]:hidden">Filtrar</summary>
                    <form method="GET" action="{{ route('vehicles.index') }}" class="absolute z-20 mt-2 grid w-52 gap-2 rounded bg-white p-3 shadow-md">
                        <input type="hidden" name="q" value="{{ request('q') }}">
                        <label for="type" class="text-sm">Tipo de veículo</label>
                        <select id="type" name="type" class="rounded border border-gray-200 p-2 text-sm">
                            <option value="">Todos</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        <label for="sort" class="text-sm">Prefixo</label>
                        <select id="sort" name="sort" class="rounded border border-gray-200 p-2 text-sm">
                            <option value="asc" @selected(request('sort', 'asc') === 'asc')>Crescente</option>
                            <option value="desc" @selected(request('sort') === 'desc')>Decrescente</option>
                        </select>
                        <button class="rounded bg-[#593E75] p-2 text-sm text-white">Aplicar</button>
                    </form>
                </details>
                <form method="GET" action="{{ route('vehicles.index') }}" class="relative order-last w-full md:order-none md:ml-auto md:w-auto md:min-w-48 md:flex-1 md:max-w-xs">
                    <input name="q" type="search" value="{{ request('q') }}" placeholder="Pesquisar veículo" aria-label="Pesquisar veículo"
                           data-vehicle-search class="w-full rounded border border-gray-200 bg-white py-2 pr-10 pl-3 text-sm shadow-sm">
                    <input type="hidden" name="type" value="{{ request('type') }}">
                    <input type="hidden" name="sort" value="{{ request('sort', 'asc') }}">
                    <svg class="pointer-events-none absolute top-1/2 right-3 h-5 w-5 -translate-y-1/2 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>
                    </svg>
                </form>
                @include('partials.profile-controls')
            </div>
            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
            @endif
            @if ($errors->any() && ! old('vehicle_drawer'))
                <div class="mb-4 rounded bg-red-100 p-3 text-red-800" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <div class="md:-mx-6">
                <table class="block w-full text-left text-sm md:table">
                    <thead class="hidden md:table-header-group">
                        <tr class="border-b border-gray-200">
                            @foreach (['Prefixo', 'Placa', 'Modelo', 'Chassi', 'Tipo de veículo', 'Capacidade', 'Ano'] as $heading)
                                <th class="px-3 py-4 font-medium first:md:pl-8">{{ $heading }}</th>
                            @endforeach
                            <th class="w-12"><span class="sr-only">Opções do veículo</span></th>
                        </tr>
                    </thead>
                    <tbody class="grid gap-3 md:table-row-group">
                        @forelse ($vehicles as $vehicle)
                            <tr class="relative grid grid-cols-2 gap-x-3 rounded border border-gray-200 bg-white p-3 text-gray-500 md:table-row md:border-0 md:border-b md:bg-transparent">
                                @foreach (['prefix' => 'Prefixo', 'plate' => 'Placa', 'model' => 'Modelo', 'chassis' => 'Chassi', 'vehicle_type' => 'Tipo de veículo', 'capacity' => 'Capacidade', 'year' => 'Ano'] as $field => $label)
                                    <td class="block min-w-0 break-words py-1 md:table-cell md:px-3 md:py-4 first:md:pl-8">
                                        <span class="block text-xs font-medium text-gray-600 md:hidden">{{ $label }}</span>
                                        {{ $vehicle->{$field} ?? '—' }}
                                    </td>
                                @endforeach
                                <td class="col-span-2 justify-self-end md:table-cell md:px-3 md:py-4">
                                    <details class="relative" data-vehicle-menu>
                                        <summary class="cursor-pointer list-none px-2 font-bold tracking-widest text-[#383838] [&::-webkit-details-marker]:hidden" aria-label="Opções de {{ $vehicle->prefix }}">•••</summary>
                                        <div class="absolute right-0 z-20 mt-1 grid w-40 gap-1.5">
                                            <a href="{{ route('vehicles.edit', $vehicle) }}" data-vehicle-edit
                                               data-vehicle="{{ json_encode([...$vehicle->only(['id', 'name', 'prefix', 'plate', 'model', 'chassis', 'vehicle_type', 'seat_type', 'capacity', 'company', 'year']), 'amenities' => array_values(array_filter($vehicle->amenities ?? [], fn ($amenity) => ! \App\Models\Vehicle::isRetiredAmenity($amenity))), 'update' => route('vehicles.update', $vehicle), 'delete' => route('vehicles.destroy', $vehicle)]) }}"
                                               class="flex items-center gap-2 rounded bg-white px-3 py-2 text-sm shadow-sm hover:bg-gray-100">
                                                @include('partials.user-action-icon', ['name' => 'edit']) Editar veículo
                                            </a>
                                            <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Deletar este veículo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="flex w-full items-center gap-2 rounded bg-white px-3 py-2 text-left text-sm shadow-sm hover:bg-gray-100">
                                                    @include('partials.user-action-icon', ['name' => 'delete']) Deletar veículo
                                                </button>
                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-3 py-6 text-gray-500">Nenhum veículo encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $vehicles->links() }}</div>
        </main>
    </div>
    @include('vehicles.drawer')
    <script>
        const vehicleSearch = document.querySelector('[data-vehicle-search]');
        let searchTimer;
        vehicleSearch.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => vehicleSearch.form.requestSubmit(), 700);
        });
        document.addEventListener('click', (event) => {
            document.querySelectorAll('[data-vehicle-menu][open]').forEach((menu) => {
                if (!menu.contains(event.target)) menu.open = false;
            });
        });
    </script>
</body>
</html>
