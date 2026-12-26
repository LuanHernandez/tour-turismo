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
            <div class="w-full max-w-[460px]">
                <img
                    src="{{ asset('images/coinpel.png') }}"
                    alt="Logo da COINPEL"
                    class="mx-auto mb-10 h-auto w-full max-w-[460px] object-contain"
                >

                <form method="POST" action="{{ route('login.store') }}" class="mx-auto w-full max-w-[450px]">
    @csrf

    <h2 class="mb-4 font-['Roboto',sans-serif] text-[20px] leading-[15px] font-medium">Faça login:</h2>

    <label for="email" class="sr-only">E-mail</label>
    <input
        id="email"
        name="email"
        type="email"
        placeholder="E-mail"
        value="{{ old('email') }}"
        autocomplete="email"
        required
        class="mb-4 h-[45px] w-full rounded border border-gray-300 px-3"
    >

    @error('email')
        <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
    @enderror

    <label for="password" class="sr-only">Senha</label>
    <input
        id="password"
        name="password"
        type="password"
        placeholder="Senha"
        autocomplete="current-password"
        required
        class="mb-5 h-[45px] w-full rounded border border-gray-300 px-3"
    >

    <button
        type="submit"
        class="h-[45px] w-full rounded bg-[#533d70] px-3 text-white"
    >
        Entrar
    </button>
</form>
            </div>
        </section>

        @include('partials.auth-illustration')
    </main>
</body>
</html>
