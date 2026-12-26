<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Troca de senha | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-gray-800">
    <main class="min-h-screen md:grid md:grid-cols-2">
        <section class="flex min-h-screen items-center justify-center p-8">
            <div class="auth-text-layout w-full max-w-[460px]">
                <img src="{{ asset('images/coinpel.png') }}" alt="COINPEL"
                     class="mx-auto block h-auto w-full">
                <form method="POST" action="{{ route('password.update') }}"
                      class="relative z-10 mx-auto -mt-[26%] w-full max-w-[455px] rounded bg-white p-6 font-['Roboto',sans-serif] shadow-[0_0_18px_rgba(0,0,0,0.14)] md:min-h-[376px] md:p-[30px]">
                    @csrf
                    <button type="submit" form="first-access-logout" aria-label="Fechar e voltar ao login"
                            class="absolute right-6 top-6 text-[#A3A3A3] after:absolute after:-inset-2 after:content-[''] md:right-[30px] md:top-[30px]">
                        <svg width="14" height="14" viewBox="0 0 337 369" fill="currentColor" shape-rendering="geometricPrecision" aria-hidden="true">
                            <path d="M5 0h74l88 129L256 0h70L207 171c45 65 91 129 130 198h-72c-30-53-64-104-99-152-36 50-68 101-98 152H0c38-69 81-133 127-194z"/>
                        </svg>
                    </button>
                    <h1 class="mb-2 text-base font-medium text-[#383838]">Cria uma nova senha:</h1>
                    <p class="mb-4 text-[15px] font-normal leading-[19px] text-[#A3A3A3]">
                        No seu primeiro acesso é necessário trocar a senha <br class="auth-text-break">
                        provisória. É obrigatório que a senha tenha no mínimo <br class="auth-text-break">
                        8 caracteres.
                    </p>

                    <label for="password" class="mb-2 block text-sm font-normal text-[#A3A3A3]">Nova senha:</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                           class="mb-4 h-[38px] w-full rounded border border-[#DEDEDE] px-3 focus-visible:outline-1 focus-visible:outline-[#BDBDBD]">
                    @error('password')
                        <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <label for="password_confirmation" class="mb-2 block text-sm font-normal text-[#A3A3A3]">Repetir senha:</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           autocomplete="new-password" required class="mb-5 h-[38px] w-full rounded border border-[#DEDEDE] px-3 focus-visible:outline-1 focus-visible:outline-[#BDBDBD]">
                    <button type="submit" class="h-[38px] w-full rounded bg-[#533d70] px-3 text-white">Confirmar</button>
                </form>
                <form id="first-access-logout" method="POST" action="{{ route('logout') }}">
                    @csrf
                </form>
            </div>
        </section>
        @include('partials.auth-illustration')
    </main>
</body>
</html>
