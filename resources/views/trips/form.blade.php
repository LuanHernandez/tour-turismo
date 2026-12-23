@php
    $editing = isset($trip) && $trip->exists;

    $fields = [
        'name' => ['Nome da viagem', 'text'],
        'trip_rule' => ['Regra da viagem', 'text'],
        'origin' => ['Origem', 'text'],
        'destination' => ['Destino', 'text'],
        'departure_at' => ['Data e horário de saída', 'datetime-local'],
        'arrival_at' => ['Data e horário de chegada', 'datetime-local'],
        'ticket_price' => ['Valor da passagem (R$)', 'number'],
        'passenger_count' => ['Número de passageiros', 'number'],
    ];
@endphp

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Viagem | COINPEL</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">
    <main class="mx-auto max-w-3xl p-6 md:p-10">
        <a href="{{ route('trips.index') }}" class="text-[#533d70] underline">
            Voltar para viagens
        </a>

        <section class="mt-6 rounded bg-white p-6 shadow">
            <h1 class="mb-6 text-2xl font-semibold">
                {{ $editing ? 'Editar viagem' : 'Nova viagem' }}
            </h1>

            @if ($errors->any())
                <div class="mb-4 rounded bg-red-100 p-3 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ $editing ? route('trips.update', $trip) : route('trips.store') }}">
                @csrf

                @if ($editing)
                    @method('PUT')
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($fields as $field => [$label, $type])
                        @php
                            $value = $trip->{$field} ?? '';

                            if ($type === 'datetime-local' && $value) {
                                $value = $value->format('Y-m-d\TH:i');
                            }
                        @endphp

                        <div>
                            <label for="{{ $field }}" class="mb-1 block font-medium">
                                {{ $label }}
                            </label>

                            <input
                                id="{{ $field }}"
                                name="{{ $field }}"
                                type="{{ $type }}"
                                value="{{ old($field, $value) }}"
                                @if ($field === 'ticket_price') step="0.01" min="0" @endif
                                @if ($field === 'passenger_count') step="1" min="1" @endif
                                required
                                class="w-full rounded border border-gray-300 p-3"
                            >
                        </div>
                    @endforeach

                    <div>
                        <label for="vehicle_id" class="mb-1 block font-medium">
                            Veículo
                        </label>

                        <select id="vehicle_id" name="vehicle_id" required
                                class="w-full rounded border border-gray-300 p-3">
                            <option value="">Selecione um veículo</option>

                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}"
                                    @selected(old('vehicle_id', $trip->vehicle_id ?? '') == $vehicle->id)>
                                    {{ $vehicle->prefix }} - {{ $vehicle->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="driver_id" class="mb-1 block font-medium">
                            Motorista
                        </label>

                        <select id="driver_id" name="driver_id" required
                                class="w-full rounded border border-gray-300 p-3">
                            <option value="">Selecione um motorista</option>

                            @foreach ($drivers as $driver)
                                <option value="{{ $driver->id }}"
                                    @selected(old('driver_id', $trip->driver_id ?? '') == $driver->id)>
                                    {{ $driver->name }} — CNH {{ $driver->cnh_category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit"
                        class="mt-6 w-full rounded bg-[#533d70] p-3 text-white">
                    {{ $editing ? 'Salvar alterações' : 'Cadastrar viagem' }}
                </button>
            </form>
        </section>
    </main>
</body>
</html>