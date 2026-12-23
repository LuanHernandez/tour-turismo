<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-gray-800">
    <main class="min-h-screen md:grid md:grid-cols-2">

        <section class="flex min-h-screen items-center justify-center p-8">
            <div class="w-full max-w-sm">
                <h1 class="mb-10 text-center text-5xl font-bold text-[#533d70]">
                    COINPEL
                </h1>

                <h2 class="mb-4 text-xl font-semibold">Faça login</h2>

                <label for="email" class="block text-sm">E-mail</label>
                <input id="email" type="email"
                    class="mb-4 w-full rounded border border-gray-300 p-3">

                <label for="password" class="block text-sm">Senha</label>
                <input id="password" type="password"
                    class="mb-5 w-full rounded border border-gray-300 p-3">

                <button type="button"
                    class="w-full rounded bg-[#533d70] p-3 text-white">
                    Entrar
                </button>
            </div>
        </section>

        <aside class="hidden items-end justify-center bg-[#533d70] p-12 text-white md:flex">
            <p class="text-2xl">Gestão de viagens</p>
        </aside>

    </main>
</body>
</html>