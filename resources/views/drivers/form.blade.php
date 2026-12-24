@php
    $driver = $driver ?? null;
    $editing = $driver && $driver->exists;

    $fields = [
        'name' => 'Nome',
        'registration_number' => 'Matrícula',
        'cpf' => 'CPF',
        'cnh_number' => 'Número da CNH',
        'phone' => 'Telefone',
        'email' => 'E-mail',
    ];
@endphp

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Motorista | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <main class="mx-auto max-w-3xl p-6 md:p-10">
        <a href="{{ route('drivers.index') }}" class="text-[#533d70] underline">
            Voltar para motoristas
        </a>

        <section class="mt-6 rounded bg-white p-6 shadow">
            <h1 class="mb-6 text-2xl font-semibold">
                {{ $editing ? 'Editar motorista' : 'Novo motorista' }}
            </h1>

            <form method="POST"
                  action="{{ $editing ? route('drivers.update', $driver) : route('drivers.store') }}">
                @csrf

                @if ($editing)
                    @method('PUT')
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($fields as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="mb-1 block font-medium">
                                {{ $label }}
                            </label>

                            <input
                                id="{{ $field }}"
                                name="{{ $field }}"
                                type="{{ $field === 'email' ? 'email' : 'text' }}"
                                value="{{ old($field, $driver?->{$field} ?? '') }}"
                                class="w-full rounded border border-gray-300 p-3"
                            >

                            @error($field)
                                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div>
                        <label for="cnh_category" class="mb-1 block font-medium">
                            Categoria da CNH
                        </label>

                        <select id="cnh_category" name="cnh_category"
                                class="w-full rounded border border-gray-300 p-3">
                            <option value="">Selecione</option>

                           @foreach (['A', 'B', 'C', 'D', 'E', 'AB', 'AC', 'AD', 'AE'] as $category)
                                <option value="{{ $category }}"
                                    @selected(old('cnh_category', $driver?->cnh_category ?? '') === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>

                        @error('cnh_category')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cnh_expires_at" class="mb-1 block font-medium">
                            Validade da CNH
                        </label>

                        <input id="cnh_expires_at"
                               name="cnh_expires_at"
                               type="date"
                               value="{{ old('cnh_expires_at', $driver?->cnh_expires_at?->format('Y-m-d') ?? '') }}"
                               class="w-full rounded border border-gray-300 p-3">

                        @error('cnh_expires_at')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                        class="mt-6 w-full rounded bg-[#533d70] p-3 text-white">
                    Salvar motorista
                </button>
            </form>
        </section>
    </main>
</body>
</html>
