@php
    $editing = isset($vehicle) && $vehicle->exists;

    $fields = [
        'name' => 'Nome',
        'prefix' => 'Prefixo',
        'plate' => 'Placa',
        'model' => 'Modelo',
        'chassis' => 'Chassi',
        'vehicle_type' => 'Tipo de veículo',
        'capacity' => 'Capacidade',
        'company' => 'Empresa',
        'year' => 'Ano',
    ];
@endphp

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veículo | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <main class="mx-auto max-w-3xl p-6 md:p-10">
        <a href="{{ route('vehicles.index') }}" class="text-[#533d70] underline">
            Voltar para veículos
        </a>

        <section class="mt-6 rounded bg-white p-6 shadow">
            <h1 class="mb-6 text-2xl font-semibold">
                {{ $editing ? 'Editar veículo' : 'Novo veículo' }}
            </h1>

            <form method="POST"
                  action="{{ $editing ? route('vehicles.update', $vehicle) : route('vehicles.store') }}">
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
                                type="{{ in_array($field, ['capacity', 'year']) ? 'number' : 'text' }}"
                                value="{{ old($field, $vehicle->{$field} ?? '') }}"
                                class="w-full rounded border border-gray-300 p-3"
                            >

                            @error($field)
                                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>

                @php
                    $amenities = ['Ar-condicionado', 'Wi-Fi', 'Banheiro', 'Reclinação'];
                    $selectedAmenities = old('amenities', $vehicle->amenities ?? []);
                @endphp

                <fieldset class="mt-6">
                    <legend class="mb-2 font-medium">Comodidades</legend>

                    <div class="flex flex-wrap gap-4">
                        @foreach ($amenities as $amenity)
                            <label class="flex items-center gap-2">
                                <input type="checkbox"
                                       name="amenities[]"
                                       value="{{ $amenity }}"
                                       @checked(in_array($amenity, $selectedAmenities ?? []))>
                                {{ $amenity }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <button type="submit"
                        class="mt-6 w-full rounded bg-[#533d70] p-3 text-white">
                    Salvar veículo
                </button>
            </form>
        </section>
    </main>
</body>
</html>