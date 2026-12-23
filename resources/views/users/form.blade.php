@php
    $user = $user ?? null;
    $editing = $user && $user->exists;
@endphp

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrador | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <main class="mx-auto max-w-3xl p-6 md:p-10">
        <a href="{{ route('users.index') }}" class="text-[#533d70] underline">
            Voltar para usuários
        </a>

        <section class="mt-6 rounded bg-white p-6 shadow">
            <h1 class="mb-6 text-2xl font-semibold">
                {{ $editing ? 'Editar administrador' : 'Novo administrador' }}
            </h1>

            <form method="POST"
                  action="{{ $editing ? route('users.update', $user) : route('users.store') }}">
                @csrf

                @if ($editing)
                    @method('PUT')
                @endif

                <div class="grid gap-4">
                    <div>
                        <label for="name" class="mb-1 block font-medium">Nome</label>
                        <input id="name" name="name" type="text"
                               value="{{ old('name', $user?->name) }}"
                               required
                               class="w-full rounded border border-gray-300 p-3">
                        @error('name')
                            <p class="text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1 block font-medium">E-mail</label>
                        <input id="email" name="email" type="email"
                               value="{{ old('email', $user?->email) }}"
                               required
                               class="w-full rounded border border-gray-300 p-3">
                        @error('email')
                            <p class="text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block font-medium">
                            Senha temporária
                        </label>
                        <input id="password" name="password" type="password"
                               autocomplete="new-password"
                               @required(! $editing)
                               class="w-full rounded border border-gray-300 p-3">

                        @if ($editing)
                            <p class="mt-1 text-sm text-gray-600">
                                Deixe em branco para manter a senha atual.
                            </p>
                        @endif

                        @error('password')
                            <p class="text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block font-medium">
                            Confirmar senha
                        </label>
                        <input id="password_confirmation" name="password_confirmation"
                               type="password" autocomplete="new-password"
                               class="w-full rounded border border-gray-300 p-3">
                    </div>
                </div>

                <button type="submit"
                        class="mt-6 w-full rounded bg-[#533d70] p-3 text-white">
                    Salvar administrador
                </button>
            </form>
        </section>
    </main>
</body>
</html>