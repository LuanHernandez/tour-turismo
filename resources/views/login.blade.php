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
                <img
                    src="{{ asset('images/coinpel.png') }}"
                    alt="Logo da COINPEL"
                    class="mx-auto mb-10 w-48"
                >

                <form method="POST" action="{{ route('login.store') }}">
    @csrf

    <h2 class="mb-4 text-xl font-semibold">Faça login</h2>

    <label for="email" class="block text-sm">E-mail</label>
    <input
        id="email"
        name="email"
        type="email"
        value="{{ old('email') }}"
        autocomplete="email"
        required
        class="mb-4 w-full rounded border border-gray-300 p-3"
    >

    @error('email')
        <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <label for="password" class="block text-sm">Senha</label>
    <input
        id="password"
        name="password"
        type="password"
        autocomplete="current-password"
        required
        class="mb-5 w-full rounded border border-gray-300 p-3"
    >

    <button
        type="submit"
        class="w-full rounded bg-[#533d70] p-3 text-white"
    >
        Entrar
    </button>
</form>
            </div>
        </section>

        <aside class="relative hidden min-h-screen overflow-hidden bg-[#593E75] md:block">
    <img
        src="{{ asset('images/login-illustration.png') }}"
        alt=""
        class="absolute bottom-0 -left-1 h-auto w-[calc(100%+4px)] max-w-none"
    >
</aside>
    </main>
</body>
</html>