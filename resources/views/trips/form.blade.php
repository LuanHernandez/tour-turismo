@php
    $trip = $trip ?? null;
    $editing = $trip && $trip->exists;
    $statusOptions = [
        'cancelled' => ['Cancelada', 'status-cancelada.svg'],
        'in_progress' => ['Em andamento', 'status-em-andamento.svg'],
        'finished' => ['Concluída', 'status-concluida.svg'],
    ];
    $selectedStatus = old('status', $editing ? $trip->effectiveStatus() : 'in_progress');
    $selectedStatus = array_key_exists($selectedStatus ?? '', $statusOptions) ? $selectedStatus : 'in_progress';
    $fields = [
        'name' => ['Nome da viagem:', 'text', $trip?->name],
        'trip_rule' => ['Regra:', 'text', $trip?->trip_rule],
        'departure_date' => ['Data:', 'date', $trip?->departure_at?->format('Y-m-d')],
        'departure_time' => ['Horário de Saída:', 'time', $trip?->departure_at?->format('H:i')],
        'origin' => ['Origem:', 'text', $trip?->origin],
        'destination' => ['Destino:', 'text', $trip?->destination],
        'ticket_price' => ['Valor da passagem avulsa:', 'text', $trip?->ticket_price !== null ? number_format((float) $trip->ticket_price, 2, ',', '.') : null],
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
<body class="trip-typography bg-[#f8f8f8] text-[#383838]">
    <div class="min-h-screen md:flex">
        @include('partials.sidebar')
        <main class="min-w-0 flex-1 p-4 md:p-6">
            <header class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('trips.index') }}"
                   class="inline-flex h-7 w-28 items-center justify-center rounded bg-white text-sm shadow-[0_1px_5px_rgba(0,0,0,0.10)]">
                    Voltar
                </a>
                @include('partials.profile-controls', ['showNotifications' => false])
            </header>
            @if ($editing)
                <h1 class="mx-[-16px] my-5 bg-[#E5E5E5] p-3 text-center text-xl md:mx-[-24px]">
                    {{ $trip->origin }} <span class="font-bold">&gt;</span> {{ $trip->destination }}
                </h1>
            @endif
            <section class="mt-6 p-2">
                @if ($errors->any())
                    <div class="mb-4 rounded bg-red-100 p-3 text-red-800" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                <form method="POST" action="{{ $editing ? route('trips.update', $trip) : route('trips.store') }}">
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <details id="trip-status-menu" class="relative mb-6 w-fit">
                        <summary class="cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                            <img id="trip-status-current" src="{{ asset('images/figma/'.$statusOptions[$selectedStatus][1]) }}"
                                 alt="{{ $statusOptions[$selectedStatus][0] }}" width="177" height="35"
                                 class="block h-[35px] w-[177px]">
                        </summary>
                        <fieldset class="absolute z-20 mt-1 grid gap-1">
                            <legend class="sr-only">Selecionar status</legend>
                            @foreach ($statusOptions as $value => [$label, $image])
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="{{ $value }}" class="peer sr-only"
                                           data-image="{{ asset('images/figma/'.$image) }}" data-label="{{ $label }}"
                                           @checked($selectedStatus === $value) required>
                                    <img src="{{ asset('images/figma/'.$image) }}" alt="{{ $label }}" width="177" height="35"
                                         class="rounded peer-focus-visible:outline-2">
                                </label>
                            @endforeach
                        </fieldset>
                    </details>
                    <h2 class="mb-4 text-lg font-medium text-[#383838]">
                        {{ $editing ? 'Informações da viagem' : 'Nova viagem' }}
                    </h2>
                    <div class="grid gap-4 md:grid-cols-2 md:gap-x-8">
                        @foreach ($fields as $field => [$label, $type, $value])
                            @if ($field === 'departure_time')
                                <div class="grid min-w-0 grid-cols-2 gap-2">
                                    <div class="min-w-0">
                                        <label for="departure_time" class="mb-1 block text-sm text-gray-500">Horário de Saída:</label>
                                        <input id="departure_time" name="departure_time" type="time" data-date-input required
                                               value="{{ old('departure_time', $value) }}"
                                               class="w-full min-w-0 rounded border border-gray-300 px-2 py-2 text-sm font-normal">
                                    </div>
                                    <div class="min-w-0">
                                        <label for="arrival_time" class="mb-1 block text-sm text-gray-500">Horário de chegada:</label>
                                        <input id="arrival_time" name="arrival_time" type="time" data-date-input
                                               value="{{ old('arrival_time', $trip?->arrival_at?->format('H:i')) }}"
                                               class="w-full min-w-0 rounded border border-gray-300 px-2 py-2 text-sm font-normal">
                                    </div>
                                </div>
                            @else
                            <div @class(['md:col-span-2' => $field === 'name'])>
                                <label for="{{ $field }}" class="mb-1 block text-sm text-gray-500">{{ $label }}</label>
                                @if ($field === 'trip_rule')
                                    @php
                                        $ruleOptions = ['Turismo', 'Faculdade'];
                                    @endphp
                                    <div class="relative">
                                        <select id="{{ $field }}" name="{{ $field }}" required
                                                class="w-full appearance-none rounded border border-gray-300 py-2 pr-10 pl-3 text-sm font-normal">
                                            <option value="">Selecione a regra</option>
                                            @foreach ($ruleOptions as $rule)
                                                <option value="{{ $rule }}" @selected(old($field, $value) === $rule)>{{ $rule }}</option>
                                            @endforeach
                                        </select>
                                        @include('partials.select-chevron')
                                    </div>
                                @else
                                    @if ($field === 'ticket_price')
                                        <div class="relative">
                                            <span class="currency-symbol pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm leading-none text-[#383838]" aria-label="Reais">R<span class="currency-dollar">$</span></span>
                                    @endif
                                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $value) }}"
                                           @if ($field === 'ticket_price') inputmode="decimal" @endif
                                           @if ($field === 'departure_date') max="2099-12-31" @endif
                                           @if (in_array($type, ['date', 'time'], true)) data-date-input @endif
                                           required class="w-full rounded border border-gray-300 {{ $field === 'ticket_price' ? 'pl-11 pr-3' : 'px-3' }} py-2 text-sm font-normal">
                                    @if ($field === 'ticket_price')
                                        </div>
                                    @endif
                                @endif
                            </div>
                            @endif
                        @endforeach
                    </div>
                    <h3 class="mt-6 mb-3 text-base font-medium text-[#383838]">Dados do Veículo:</h3>
                    <div class="grid gap-4 md:grid-cols-2 md:gap-x-8">
                        <div>
                            <label for="vehicle_id" class="mb-1 block text-sm text-gray-500">Veículo:</label>
                            <div class="relative">
                            <select id="vehicle_id" name="vehicle_id" required class="w-full appearance-none rounded border border-gray-300 py-2 pr-10 pl-3 text-sm font-normal">
                                <option value="">Selecione um veículo</option>
                                @foreach ($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $trip?->vehicle_id) == $vehicle->id)>
                                        {{ $vehicle->prefix }} - {{ $vehicle->name }}
                                    </option>
                                @endforeach
                            </select>
                            @include('partials.select-chevron')
                            </div>
                        </div>
                        <div>
                            <label for="passenger_count" class="mb-1 block text-sm text-gray-500">Número de passageiros:</label>
                            <input id="passenger_count" name="passenger_count" type="number" min="1" step="1" required
                                   value="{{ old('passenger_count', $trip?->passenger_count) }}"
                                   class="w-full rounded border border-gray-300 px-3 py-2 text-sm font-normal">
                        </div>
                    </div>
                    <h3 class="mt-6 mb-3 text-base font-medium text-[#383838]">Motorista:</h3>
                    <div class="grid gap-4 md:grid-cols-2 md:gap-x-8">
                        <div>
                            <label for="driver_id" class="mb-1 block text-sm text-gray-500">Nome:</label>
                            <div class="relative">
                            <select id="driver_id" name="driver_id" required class="w-full appearance-none rounded border border-gray-300 py-2 pr-10 pl-3 text-sm font-normal">
                                <option value="" data-registration="">Selecione um motorista</option>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}" data-registration="{{ $driver->registration_number }}"
                                            @selected(old('driver_id', $trip?->driver_id) == $driver->id)>
                                        {{ $driver->name }}
                                    </option>
                                @endforeach
                            </select>
                            @include('partials.select-chevron')
                            </div>
                        </div>
                        <div>
                            <label for="driver-registration" class="mb-1 block text-sm text-gray-500">Matrícula:</label>
                            <input id="driver-registration" readonly class="w-full rounded border border-gray-300 px-3 py-2 text-sm font-normal text-gray-500">
                        </div>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <button type="submit" class="inline-flex h-[38px] w-[330px] max-w-full items-center justify-center rounded bg-[#593E75] text-sm text-white">
                            {{ $editing ? 'Salvar alterações' : 'Cadastrar viagem' }}
                        </button>
                        <a href="{{ route('trips.index') }}" class="inline-flex h-[38px] w-[330px] max-w-full items-center justify-center rounded border border-gray-500 text-sm">Cancelar</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
    <script>
        const ticketPrice = document.getElementById('ticket_price');
        const priceFormatter = new Intl.NumberFormat('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        ticketPrice.addEventListener('blur', () => {
            const raw = ticketPrice.value.trim();
            if (!raw) return;
            const normalized = raw.includes(',') ? raw.replace(/\./g, '').replace(',', '.') : raw;
            if (/^\d+(?:\.\d{1,2})?$/.test(normalized)) {
                ticketPrice.value = priceFormatter.format(Number(normalized));
            }
        });
        const statusMenu = document.getElementById('trip-status-menu');
        const currentStatus = document.getElementById('trip-status-current');
        statusMenu.querySelectorAll('input[name="status"]').forEach((option) => {
            option.addEventListener('change', () => {
                currentStatus.src = option.dataset.image;
                currentStatus.alt = 'Status: ' + option.dataset.label;
                statusMenu.open = false;
                statusMenu.querySelector('summary').focus();
            });
        });
        document.addEventListener('click', (event) => {
            if (!statusMenu.contains(event.target)) statusMenu.open = false;
        });
        statusMenu.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                statusMenu.open = false;
                statusMenu.querySelector('summary').focus();
            }
        });
        const driver = document.getElementById('driver_id');
        const registration = document.getElementById('driver-registration');
        const updateRegistration = () => registration.value = driver.selectedOptions[0]?.dataset.registration || '';
        driver.addEventListener('change', updateRegistration);
        updateRegistration();
    </script>
</body>
</html>
