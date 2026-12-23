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
        <aside class="bg-[#533d70] p-6 text-white md:w-60">
            <h1 class="mb-8 text-2xl font-bold">COINPEL</h1>

            <nav class="space-y-3">
                <p class="font-semibold">Painel</p>
                <p>Viagens</p>
                <p>Veículos</p>
                <p>Motoristas</p>
                <p>Usuários</p>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            <header class="mb-10 flex items-center justify-between gap-4">
                <p>Olá, {{ auth()->user()->name }}</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded bg-[#533d70] px-4 py-2 text-white">
                        Sair
                    </button>
                </form>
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