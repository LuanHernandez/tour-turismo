<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Viagens | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen md:flex">
        <aside class="bg-[#533d70] p-6 text-white md:w-60">
            <h1 class="mb-8 text-2xl font-bold">COINPEL</h1>

            <nav class="space-y-3">
                <a class="block" href="{{ route('dashboard') }}">Painel</a>
                <a class="block font-bold" href="{{ route('trips.index') }}">Viagens</a>
                <a class="block" href="{{ route('vehicles.index') }}">Veículos</a>
                <a class="block" href="{{ route('drivers.index') }}">Motoristas</a>
                <a class="block" href="{{ route('users.index') }}">Usuários</a>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 p-6 md:p-10">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-2xl font-semibold">Viagens</h2>

                <a href="{{ route('trips.create') }}"
                   class="rounded bg-[#533d70] px-5 py-3 text-white">
                    Nova viagem
                </a>
            </div>

            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            <div class="overflow-x-auto rounded bg-white shadow">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Partida</th>
                            <th class="p-3">Rota</th>
                            <th class="p-3">Veículo</th>
                            <th class="p-3">Motorista</th>
                            <th class="p-3">Passageiros</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trips as $trip)
                            <tr class="border-t border-gray-200">
                                <td class="p-3">{{ $trip->name }}</td>
                                <td class="p-3">{{ $trip->departure_at->format('d/m/Y H:i') }}</td>
                                <td class="p-3">{{ $trip->origin }} → {{ $trip->destination }}</td>
                                <td class="p-3">{{ $trip->vehicle->name }}</td>
                                <td class="p-3">{{ $trip->driver->name }}</td>
                                <td class="p-3">{{ $trip->passenger_count }}</td>
                                <td class="p-3">
                                    <div class="flex items-center gap-3">
                                        <a class="text-[#533d70] underline"
                                           href="{{ route('trips.edit', $trip) }}">
                                            Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('trips.destroy', $trip) }}"
                                              onsubmit="return confirm('Excluir esta viagem?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-700">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500">
                                    Nenhuma viagem cadastrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $trips->links() }}
            </div>
        </main>
    </div>
</body>
</html>