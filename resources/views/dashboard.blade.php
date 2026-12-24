<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="min-h-screen md:flex">

        @include('partials.sidebar')

        <main class="flex-1 p-6 md:p-10">
            <header class="mb-10 flex items-center justify-between gap-4">
    <p>Olá, {{ auth()->user()->name }}</p>

    <div class="flex items-center gap-3">
        <a href="{{ route('users.index') }}"
           class="rounded bg-[#593E75] px-4 py-2 text-white">
            Usuários
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="rounded bg-[#593E75] px-4 py-2 text-white">
                Sair
            </button>
        </form>
    </div>
</header>
            <h2 class="text-2xl font-semibold">
                Painel administrativo
            </h2>

            <p class="mt-2 text-gray-600">
                Gestão de viagens de turismo.
            </p>
        </main>
    </div>
</body>
</html>