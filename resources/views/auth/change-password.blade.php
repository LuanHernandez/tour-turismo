<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Troca de senha | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-gray-800">
    <main class="flex min-h-screen items-center justify-center p-6">
        <form method="POST" action="{{ route('password.update') }}"
            class="w-full max-w-sm">
            @csrf

            <img src="{{ asset('images/coinpel.png') }}"
                alt="COINPEL" class="mx-auto mb-8 w-48">

            <h1 class="mb-3 text-xl font-semibold">Crie uma nova senha</h1>

            <p class="mb-5 text-sm text-gray-600">
                No primeiro acesso, você precisa trocar a senha temporária.
            </p>

            <label for="password" class="block text-sm">Nova senha</label>
            <input id="password" name="password" type="password"
                autocomplete="new-password" required
                class="mb-4 w-full rounded border border-gray-300 p-3">

            @error('password')
                <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <label for="password_confirmation" class="block text-sm">
                Repetir senha
            </label>
            <input id="password_confirmation" name="password_confirmation"
                type="password" autocomplete="new-password" required
                class="mb-5 w-full rounded border border-gray-300 p-3">

            <button type="submit"
                class="w-full rounded bg-[#533d70] p-3 text-white">
                Confirmar
            </button>
        </form>
    </main>
</body>
</html>