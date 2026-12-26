<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#f8f8f8] text-gray-700">
    <div class="min-h-screen md:flex">
        @include('partials.sidebar')

        <main class="min-w-0 flex-1 p-4 md:p-6">
            <div class="mb-2 flex flex-wrap items-center gap-3">
                <a href="{{ route('users.create') }}"
                   data-user-drawer data-action="{{ route('users.store') }}"
                   class="flex h-[38px] w-[159px] items-center justify-center whitespace-nowrap rounded bg-[#593E75] text-sm font-semibold text-white">
                    + Adicionar usuário
                </a>

                <form method="GET" action="{{ route('users.index') }}"
                      class="contents">
                    <details class="relative" data-menu>
                        <summary class="flex h-[38px] w-[112px] cursor-pointer list-none items-center justify-center rounded bg-white text-sm font-semibold shadow-sm [&::-webkit-details-marker]:hidden">
                            Filtrar
                        </summary>
                        <div class="absolute left-0 z-20 mt-2 w-48 rounded bg-white p-3 shadow-lg">
                            <label for="sort" class="mb-2 block text-sm">Ordenar por</label>
                            <select id="sort" name="sort" class="w-full rounded border border-gray-300 p-2 text-sm">
                                <option value="name_asc" @selected(request('sort', 'name_asc') === 'name_asc')>Nome A–Z</option>
                                <option value="name_desc" @selected(request('sort') === 'name_desc')>Nome Z–A</option>
                                <option value="newest" @selected(request('sort') === 'newest')>Mais recentes</option>
                            </select>
                            <button type="submit" class="mt-3 w-full rounded bg-[#593E75] p-2 text-sm text-white">
                                Aplicar
                            </button>
                        </div>
                    </details>

                    <div class="relative ml-auto min-w-0 flex-1 sm:max-w-xs">
                        <input type="search" name="q" value="{{ request('q') }}"
                               aria-label="Pesquisar usuário por nome ou e-mail"
                               placeholder="Pesquisar usuário"
                               data-user-search
                               class="w-full rounded border border-gray-200 bg-white py-2 pr-10 pl-3 text-sm shadow-sm">
                        <span aria-hidden="true" class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.7" aria-hidden="true">
                                <circle cx="10.5" cy="10.5" r="6.5"/>
                                <path d="m16 16 5 5"/>
                            </svg>
                        </span>
                    </div>
                </form>

                @include('partials.profile-controls')
            </div>

            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</p>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded bg-red-100 p-3 text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="-mx-4 md:-mx-6">
                <table class="w-full table-fixed text-left text-sm">
                    <thead class="border-b border-gray-200">
                        <tr>
                            <th class="w-[30%] px-4 py-3 font-medium md:w-[275px] md:px-8">Usuário</th>
                            <th class="px-4 py-3 font-medium md:px-8">E-mail</th>
                            <th class="w-20 py-3 pr-4 md:w-24 md:pr-8"><span class="sr-only">Ações</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr class="border-b border-gray-200">
                                <td class="break-words px-4 py-5 text-gray-500 md:px-8">
                                    {{ $user->name }}
                                    @if ($user->is_blocked)
                                        <span class="block text-xs text-red-700">Bloqueado</span>
                                    @endif
                                </td>
                                <td class="break-all px-4 py-5 text-gray-500 md:px-8">{{ $user->email }}</td>
                                <td class="py-5 pr-4 text-right md:pr-8">
                                    <details class="relative inline-block text-left" data-menu>
                                        <summary aria-label="Ações para {{ $user->name }}"
                                                 class="cursor-pointer list-none rounded px-2 py-1 font-bold tracking-widest [&::-webkit-details-marker]:hidden">
                                            •••
                                        </summary>
                                        <div class="absolute right-0 z-20 mt-1 grid w-44 gap-1.5">
                                            <a href="{{ route('users.edit', $user) }}"
                                               data-user-drawer data-id="{{ $user->id }}"
                                               data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                                               data-action="{{ route('users.update', $user) }}"
                                               @if (auth()->id() !== $user->id) data-delete="{{ route('users.destroy', $user) }}" @endif
                                               class="flex items-center gap-2 rounded bg-white px-3 py-2 shadow-sm hover:bg-gray-100">
                                                @include('partials.user-action-icon', ['name' => 'edit'])
                                                Editar usuário
                                            </a>
                                            @if (auth()->id() !== $user->id)
                                                <form method="POST"
                                                      action="{{ route($user->is_blocked ? 'users.unblock' : 'users.block', $user) }}"
                                                      onsubmit="return confirm('{{ $user->is_blocked ? 'Desbloquear' : 'Bloquear' }} este usuário?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="flex w-full items-center gap-2 rounded bg-white px-3 py-2 text-left shadow-sm hover:bg-gray-100">
                                                        @include('partials.user-action-icon', ['name' => 'block'])
                                                        {{ $user->is_blocked ? 'Desbloquear usuário' : 'Bloquear usuário' }}
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                                      onsubmit="return confirm('Excluir este usuário permanentemente?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="flex w-full items-center gap-2 rounded bg-white px-3 py-2 text-left shadow-sm hover:bg-gray-100">
                                                        @include('partials.user-action-icon', ['name' => 'delete'])
                                                        Deletar usuário
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-6 text-center text-gray-500">Nenhum usuário encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $users->links() }}</div>
        </main>
    </div>
    @include('partials.user-drawer')
    <script>
        const search = document.querySelector('[data-user-search]');
        let searchTimer;
        search?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => search.form.requestSubmit(), 700);
        });
        document.addEventListener('click', (event) => {
            document.querySelectorAll('details[data-menu][open]').forEach((menu) => {
                if (!menu.contains(event.target)) menu.open = false;
            });
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                document.querySelectorAll('details[data-menu][open]').forEach((menu) => {
                    menu.open = false;
                    menu.querySelector('summary').focus();
                });
            }
        });
    </script>
</body>
</html>
