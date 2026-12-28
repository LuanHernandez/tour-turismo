<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Viagens | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="trip-typography bg-[#f8f8f8] text-[#383838]">
    <div class="min-h-screen md:flex">
        @include('partials.sidebar')
        <main class="w-full min-w-0 flex-1 p-4 md:w-auto md:p-6">
            <div class="mb-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('trips.create') }}" class="rounded bg-[#593E75] px-4 py-2 text-sm font-semibold text-white">
                    + Adicionar viagem
                </a>
                <form method="GET" action="{{ route('trips.index') }}" class="contents">
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded bg-white px-5 py-2 text-sm font-semibold shadow-sm [&::-webkit-details-marker]:hidden">
                            Filtrar
                        </summary>
                        <div class="absolute left-0 z-20 mt-2 w-48 rounded bg-white p-3 shadow-lg">
                            <label for="status" class="mb-2 block text-sm">Status</label>
                            <select id="status" name="status" class="w-full rounded border border-gray-300 p-2 text-sm">
                                <option value="">Todos</option>
                                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
                                <option value="in_progress" @selected(request('status') === 'in_progress')>Em andamento</option>
                                <option value="finished" @selected(request('status') === 'finished')>Concluída</option>
                            </select>
                            <button type="submit" class="mt-3 w-full rounded bg-[#593E75] p-2 text-sm text-white">Aplicar</button>
                        </div>
                    </details>
                    <div class="relative order-last w-full md:order-none md:ml-auto md:w-auto md:min-w-48 md:flex-1 md:max-w-xs">
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar viagem"
                               aria-label="Pesquisar viagem" data-trip-search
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

            <div class="md:-mx-6">
                <table class="block w-full text-left text-sm md:table">
                    <thead class="hidden border-b border-gray-200 md:table-header-group">
                        <tr>
                            @foreach (['Status', 'Nome', 'Data', 'Horário', 'Rota', 'Veículo', 'Regra', 'Motorista'] as $heading)
                                <th scope="col" class="whitespace-nowrap px-3 py-4 font-medium first:md:pl-8">{{ $heading }}</th>
                            @endforeach
                            <th scope="col" class="px-3 py-4"><span class="sr-only">Opções da viagem</span></th>
                        </tr>
                    </thead>
                    <tbody class="grid gap-3 md:table-row-group">
                        @forelse ($trips as $trip)
                            @php
                                $status = $trip->effectiveStatus();
                            @endphp
                            <tr class="relative grid grid-cols-2 gap-x-3 rounded border border-gray-200 bg-white p-3 text-[#9E9E9E] md:table-row md:rounded-none md:border-0 md:border-b md:bg-transparent md:p-0">
                                <td class="block min-w-0 py-1 md:table-cell md:px-3 md:py-4 first:md:pl-8">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Status</span>
                                    {{ \App\Models\Trip::STATUS_LABELS[$status] }}
                                </td>
                                <td class="block min-w-0 break-words py-1 md:table-cell md:px-3 md:py-4">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Nome</span>{{ $trip->name }}
                                </td>
                                <td class="block py-1 md:table-cell md:px-3 md:py-4">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Data</span>{{ $trip->departure_at->format('d/m/Y') }}
                                </td>
                                <td class="block py-1 md:table-cell md:px-3 md:py-4">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Horário</span>{{ $trip->departure_at->format('H:i') }}
                                </td>
                                <td class="block min-w-0 break-words py-1 md:table-cell md:px-3 md:py-4">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Rota</span>
                                    <span class="inline-flex flex-wrap items-center gap-2">
                                        {{ $trip->origin }}
                                        <svg class="h-[14px] w-[8px] shrink-0" viewBox="0 0 8 14" fill="none"
                                             stroke="#212121" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round" aria-hidden="true">
                                            <path d="M1.2 12.6286 6.6233 6.9143 1.2 1.2"/>
                                        </svg>
                                        {{ $trip->destination }}
                                    </span>
                                </td>
                                <td class="block min-w-0 break-words py-1 md:table-cell md:px-3 md:py-4">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Veículo</span>{{ $trip->vehicle->prefix }} - {{ $trip->vehicle->vehicle_type }}
                                </td>
                                <td class="block min-w-0 break-words py-1 md:table-cell md:px-3 md:py-4">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Regra</span>{{ $trip->trip_rule }}
                                </td>
                                <td class="block min-w-0 break-words py-1 md:table-cell md:px-3 md:py-4">
                                    <span class="block text-xs font-medium text-gray-500 md:hidden">Motorista</span>{{ $trip->driver->name }}
                                </td>
                                <td class="col-span-2 justify-self-end md:table-cell md:px-3 md:py-4">
                                        <button type="button" popovertarget="trip-actions-{{ $trip->id }}" data-trip-actions
                                                class="cursor-pointer rounded px-2 py-1 font-bold tracking-widest text-[#383838]"
                                                aria-label="Opções para {{ $trip->name }}">•••</button>
                                        <div id="trip-actions-{{ $trip->id }}" popover
                                             class="fixed inset-auto m-0 w-40 gap-1.5 overflow-visible bg-transparent p-0 [&:popover-open]:grid">
                                            <a href="{{ route('trips.edit', $trip) }}" class="flex items-center gap-2 rounded bg-white px-3 py-2 shadow-sm hover:bg-gray-100">
                                                @include('partials.user-action-icon', ['name' => 'edit'])
                                                Editar viagem
                                            </a>
                                            <form method="POST" action="{{ route('trips.destroy', $trip) }}"
                                                  onsubmit="return confirm('Excluir esta viagem?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex w-full items-center gap-2 rounded bg-white px-3 py-2 text-left shadow-sm hover:bg-gray-100">
                                                    @include('partials.user-action-icon', ['name' => 'delete'])
                                                    Deletar viagem
                                                </button>
                                            </form>
                                        </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="p-6 text-center text-gray-500">Nenhuma viagem encontrada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $trips->links() }}</div>
        </main>
    </div>
    <script>
        const tripSearch = document.querySelector('[data-trip-search]');
        let tripSearchTimer;
        tripSearch.addEventListener('input', () => {
            clearTimeout(tripSearchTimer);
            tripSearchTimer = setTimeout(() => tripSearch.form.requestSubmit(), 700);
        });
        document.querySelectorAll('[data-trip-actions]').forEach((button) => {
            button.addEventListener('click', () => {
                const menu = document.getElementById(button.getAttribute('popovertarget'));
                const rect = button.getBoundingClientRect();
                menu.style.left = Math.max(8, Math.min(rect.right - 160, window.innerWidth - 168)) + 'px';
                menu.style.top = Math.max(8, Math.min(rect.bottom + 4, window.innerHeight - 86)) + 'px';
            });
        });
    </script>
</body>
</html>
