<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veículos | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen md:flex">
        <aside class="bg-[#533d70] p-6 text-white md:w-60">
            <h1 class="mb-8 text-2xl font-bold">COINPEL</h1>

            <nav class="space-y-3">
                <a class="block" href="{{ route('dashboard') }}">Painel</a>
                <a class="block font-bold" href="{{ route('vehicles.index') }}">Veículos</a>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 p-6 md:p-10">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-2xl font-semibold">Veículos</h2>

                <a href="{{ route('vehicles.create') }}"
                   class="rounded bg-[#533d70] px-5 py-3 text-white">
                    Novo veículo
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
                            <th class="p-3">Prefixo</th>
                            <th class="p-3">Placa</th>
                            <th class="p-3">Modelo</th>
                            <th class="p-3">Capacidade</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicles as $vehicle)
                            <tr class="border-t border-gray-200">
                                <td class="p-3">{{ $vehicle->name }}</td>
                                <td class="p-3">{{ $vehicle->prefix }}</td>
                                <td class="p-3">{{ $vehicle->plate }}</td>
                                <td class="p-3">{{ $vehicle->model }}</td>
                                <td class="p-3">{{ $vehicle->capacity }}</td>
                                <td class="p-3">
                                    <div class="flex items-center gap-3">
                                        <a class="text-[#533d70] underline"
                                           href="{{ route('vehicles.edit', $vehicle) }}">
                                            Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('vehicles.destroy', $vehicle) }}"
                                              onsubmit="return confirm('Excluir este veículo?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-700" type="submit">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">
                                    Nenhum veículo cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $vehicles->links() }}
            </div>
        </main>
    </div>
</body>
</html>