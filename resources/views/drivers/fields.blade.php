@php
    $driver = $driver ?? null;
    $groups = [
        'Dados pessoais' => [
            'name' => ['Nome completo', 'text', true],
            'birth_date' => ['Data de nascimento', 'date', false],
            'registration_number' => ['Matrícula', 'text', false],
            'cpf' => ['CPF', 'text', true],
            'rg' => ['RG', 'text', false],
        ],
        'Endereço' => [
            'postal_code' => ['CEP', 'text', false],
            'address' => ['Logradouro', 'text', false],
            'address_number' => ['Número', 'text', false],
            'city' => ['Cidade', 'text', false],
            'state' => ['Estado', 'text', false],
        ],
        'Contato' => [
            'email' => ['E-mail', 'email', false],
            'phone' => ['Telefone', 'text', false],
        ],
        'CNH' => [
            'cnh_number' => ['Número da CNH', 'text', true],
            'cnh_expires_at' => ['Validade da CNH', 'date', true],
        ],
    ];
@endphp
@foreach ($groups as $group => $fields)
    <section class="mb-6">
        <h3 class="mb-3 font-medium">{{ $group }}</h3>
        <div @class(['grid gap-3', 'sm:grid-cols-2' => empty($drawer)])>
            @foreach ($fields as $field => [$label, $type, $required])
                @php
                    $value = $driver?->{$field};
                    if ($type === 'date' && $value) $value = $value->format('Y-m-d');
                @endphp
                <div>
                    <label for="driver-{{ $field }}" class="mb-1 block text-sm text-gray-500">{{ $label }}:</label>
                    <input id="driver-{{ $field }}" name="{{ $field }}" type="{{ $type }}"
                           value="{{ old($field, $value) }}" @required($required)
                           @if ($type === 'date') data-date-input @endif
                           @if ($field === 'state') maxlength="2" @endif
                           class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm">
                </div>
            @endforeach
            @if ($group === 'CNH')
                <div>
                    <label for="driver-category" class="mb-1 block text-sm text-gray-500">Categoria da CNH:</label>
                    <select id="driver-category" name="cnh_category" required class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm">
                        <option value="">Selecione</option>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'AB', 'AC', 'AD', 'AE'] as $category)
                            <option value="{{ $category }}" @selected(old('cnh_category', $driver?->cnh_category) === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    </section>
@endforeach
<div class="mb-4">
    <label for="driver-photo" class="mb-1 block text-sm text-gray-500">Foto de perfil:</label>
    <input id="driver-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-600">
    <p class="mt-1 text-xs text-gray-500">JPG, PNG ou WebP, até 2 MB.</p>
</div>
