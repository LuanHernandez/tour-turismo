@php
    $vehicleFields = [
        'name' => 'Nome de identificação', 'prefix' => 'Prefixo', 'plate' => 'Placa',
        'model' => 'Modelo', 'chassis' => 'Chassi', 'capacity' => 'Capacidade',
        'vehicle_type' => 'Tipo de veículo', 'year' => 'Ano', 'company' => 'Empresa',
    ];
    $amenityOptions = [
        'Internet' => 'internet', 'WC' => 'wc', 'Tomada' => 'tomada',
        'Ar-condicionado' => 'ar-condicionado', 'Geladeira' => 'geladeira',
        'Calefação' => 'calefacao', 'Vídeo' => 'video',
    ];
    $selectedAmenities = old('amenities', old('amenities_present') ? [] : ($vehicle->amenities ?? [])) ?? [];
    $selectedAmenities = array_values(array_filter($selectedAmenities, fn ($amenity) => ! \App\Models\Vehicle::isRetiredAmenity($amenity)));
    if (in_array('Wi-Fi', $selectedAmenities, true)) $selectedAmenities[] = 'Internet';
    if (in_array('Banheiro', $selectedAmenities, true)) $selectedAmenities[] = 'WC';
    $extraAmenities = array_diff($selectedAmenities, array_keys($amenityOptions), ['Wi-Fi', 'Banheiro']);
@endphp
<div class="grid gap-4">
    @foreach ($vehicleFields as $field => $label)
        <div>
            <label for="vehicle-{{ $field }}" class="mb-1 block text-sm text-gray-500">{{ $label }}:</label>
            <input id="vehicle-{{ $field }}" name="{{ $field }}"
                   type="{{ in_array($field, ['capacity', 'year'], true) ? 'number' : 'text' }}"
                   value="{{ old($field, $vehicle->{$field} ?? '') }}"
                   @if ($field === 'vehicle_type') list="vehicle-types" @endif
                   class="w-full rounded border border-gray-200 bg-white px-3 py-2 text-sm">
            @error($field)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
    @endforeach
    <datalist id="vehicle-types">
        @foreach (['Ônibus', 'Ônibus Rodoviário', 'Ônibus Urbano', 'Micro-ônibus', 'Carro', 'Moto'] as $type)
            <option value="{{ $type }}"></option>
        @endforeach
    </datalist>
    <div>
        <label for="vehicle-seat-type" class="mb-1 block text-sm text-gray-500">Bancada:</label>
        @php $seatTypes = ['Convencional', 'Executivo', 'Semi-Leito', 'Leito', 'Leito-cama']; @endphp
        <select id="vehicle-seat-type" name="seat_type" class="w-full rounded border border-gray-200 bg-white px-3 py-2 text-sm">
            <option value="">Selecione</option>
            @if (! empty($vehicle?->seat_type) && ! in_array($vehicle->seat_type, $seatTypes, true))
                @php $seatTypes[] = $vehicle->seat_type; @endphp
            @endif
            @foreach ($seatTypes as $seatType)
                <option value="{{ $seatType }}" @selected(old('seat_type', $vehicle->seat_type ?? '') === $seatType)>{{ $seatType }}</option>
            @endforeach
        </select>
        @error('seat_type')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
</div>
<fieldset class="mt-6">
    <legend class="sr-only">Comodidades</legend>
    <input type="hidden" name="amenities_present" value="1">
    <div class="mx-auto grid max-w-[290px] grid-cols-2 gap-2">
        @foreach ($amenityOptions as $label => $icon)
            <label class="relative cursor-pointer rounded border border-gray-300 bg-white has-checked:border-[#593E75] {{ $loop->last ? 'col-span-2 mx-auto w-1/2' : '' }}">
                <input type="checkbox" name="amenities[]" value="{{ $label }}" class="peer sr-only"
                       @checked(in_array($label, $selectedAmenities, true))>
                <img src="{{ asset('images/figma/amenidades/'.$icon.'.svg') }}" alt=""
                     class="block w-full rounded grayscale opacity-55 peer-checked:grayscale-0 peer-checked:opacity-100 peer-focus-visible:outline-2">
                <span class="sr-only">{{ $label }}</span>
            </label>
        @endforeach
    </div>
    <div id="vehicle-extra-amenities">
        @foreach ($extraAmenities as $amenity)
            <label class="mt-2 flex items-center gap-2 text-sm">
                <input type="checkbox" name="amenities[]" value="{{ $amenity }}" checked> {{ $amenity }}
            </label>
        @endforeach
    </div>
    @error('amenities')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</fieldset>
