@php
    $driver = $driver ?? null;
    $editing = $driver && $driver->exists;
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Motorista | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#f8f8f8] text-[#383838]">
    <div class="min-h-screen md:flex">
        @include('partials.sidebar')
        <main class="min-w-0 flex-1 p-4 md:p-6">
            <a href="{{ route('drivers.index') }}" class="inline-flex rounded bg-white px-5 py-2 text-sm shadow-sm">Voltar</a>
            <section class="mt-6">
                <h1 class="mb-4 text-xl font-medium">{{ $editing ? 'Editar motorista' : 'Novo motorista' }}</h1>
                @if ($errors->any())
                    <div class="mb-4 rounded bg-red-100 p-3 text-red-800" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                <form method="POST" enctype="multipart/form-data"
                      action="{{ $editing ? route('drivers.update', $driver) : route('drivers.store') }}">
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    @include('drivers.fields')
                    <button type="submit" class="mt-6 rounded bg-[#593E75] px-6 py-2 text-white">Salvar motorista</button>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
