<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administradores | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen md:flex">
        <aside class="bg-[#533d70] p-6 text-white md:w-60">
            <h1 class="mb-8 text-2xl font-bold">COINPEL</h1>

            <nav class="space-y-3">
                <a class="block" href="{{ route('dashboard') }}">Painel</a>
                <a class="block" href="{{ route('vehicles.index') }}">Veículos</a>
                <a class="block" href="{{ route('drivers.index') }}">Motoristas</a>
                <a class="block font-bold" href="{{ route('users.index') }}">Usuários</a>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 p-6 md:p-10">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-2xl font-semibold">Administradores</h2>

                <a href="{{ route('users.create') }}"
                   class="rounded bg-[#533d70] px-5 py-3 text-white">
                    Novo administrador
                </a>
            </div>

            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            @error('user')
                <p class="mb-4 rounded bg-red-100 p-3 text-red-800">
                    {{ $message }}
                </p>
            @enderror

            <div class="overflow-x-auto rounded bg-white shadow">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">E-mail</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-t border-gray-200">
                                <td class="p-3">{{ $user->name }}</td>
                                <td class="p-3">{{ $user->email }}</td>
                                <td class="p-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('users.edit', $user) }}"
                                           class="text-[#533d70] underline">
                                            Editar
                                        </a>

                                        @if (auth()->id() !== $user->id)
                                            <form method="POST"
                                                  action="{{ route('users.destroy', $user) }}"
                                                  onsubmit="return confirm('Excluir este administrador?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-700">
                                                    Excluir
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-6 text-center text-gray-500">
                                    Nenhum administrador cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $users->links() }}
            </div>
        </main>
    </div>
</body>
</html>