@php $editing = isset($vehicle) && $vehicle->exists; @endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veículo | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#f8f8f8] text-[#383838]">
    <main class="mx-auto max-w-xl p-6">
        <a href="{{ route('vehicles.index') }}" class="text-[#593E75]">Voltar para veículos</a>
        <h1 class="my-6 text-xl font-semibold">{{ $editing ? 'Editar veículo' : 'Novo veículo' }}</h1>
        <form method="POST" action="{{ $editing ? route('vehicles.update', $vehicle) : route('vehicles.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif
            @include('vehicles.fields', ['vehicle' => $vehicle ?? null])
            <button class="mt-6 w-full rounded bg-[#593E75] p-3 text-white">Salvar veículo</button>
        </form>
    </main>
</body>
</html>
