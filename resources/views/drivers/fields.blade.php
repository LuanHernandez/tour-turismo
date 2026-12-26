@php
    $driver = $driver ?? null;
    $groups = [
        'Dados pessoais' => [
            'name' => ['Nome completo', 'text', true],
            'birth_date' => ['Data de nascimento', 'date', true],
            'registration_number' => ['Matrícula', 'text', true],
            'cpf' => ['CPF', 'text', true],
            'rg' => ['RG', 'text', false],
        ],
        'Endereço' => [
            'postal_code' => ['CEP', 'text', true],
            'address' => ['Logradouro', 'text', true],
            'address_number' => ['Número', 'text', true],
            'city' => ['Cidade', 'text', true],
            'state' => ['Estado', 'text', true],
            'address_complement' => ['Complemento', 'text', true],
            'reference_point' => ['Ponto de referência (opcional)', 'text', false],
        ],
        'Contato' => [
            'email' => ['E-mail', 'email', true],
            'phone' => ['Telefone', 'text', true],
        ],
        'CNH' => [
            'cnh_number' => ['Número da CNH', 'text', true],
            'cnh_expires_at' => ['Validade da CNH', 'date', true],
        ],
    ];
@endphp
@foreach ($groups as $group => $fields)
    <section class="mb-8">
        <h3 class="mb-3 font-medium">{{ $group }}</h3>
        <div @class(['grid gap-5', 'grid-cols-2' => $group === 'Endereço', 'sm:grid-cols-2' => empty($drawer) && $group !== 'Endereço'])>
            @foreach ($fields as $field => [$label, $type, $required])
                @php
                    $value = $driver?->{$field};
                    if ($type === 'date' && $value) $value = $value->format('Y-m-d');
                    if ($field === 'cpf') {
                        $value = preg_replace('/^(\d{3})(\d{3})(\d{3})(\d{2})$/', '$1.$2.$3-$4', (string) old($field, $value));
                    }
                @endphp
                <div @class(['col-span-2' => $group === 'Endereço' && ! in_array($field, ['city', 'state'], true)])>
                    <label for="driver-{{ $field }}" class="mb-1 block text-sm text-gray-500">{{ $label }}:</label>
                    <input id="driver-{{ $field }}" name="{{ $field }}" type="{{ $type }}"
                           value="{{ $field === 'cpf' ? $value : old($field, $value) }}" @required($required)
                           @if ($type === 'date') data-date-input @endif
                           @if ($field === 'cpf')
                               data-driver-cpf inputmode="numeric" maxlength="14" pattern="[0-9]{3}[.][0-9]{3}[.][0-9]{3}-[0-9]{2}"
                           @endif
                           @if (in_array($field, ['cnh_number', 'postal_code'], true))
                               inputmode="numeric" pattern="[0-9]{{ $field === 'postal_code' ? '{8}' : '{11}' }}"
                               maxlength="{{ $field === 'postal_code' ? 8 : 11 }}"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, {{ $field === 'postal_code' ? 8 : 11 }})"
                           @endif
                           @if ($field === 'birth_date') max="{{ now()->subDay()->format('Y-m-d') }}" @endif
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
    <input id="driver-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
           @required(empty($drawer) && ! $driver?->photo_path) class="w-full text-sm text-gray-600">
    <p class="mt-1 text-xs text-gray-500">JPG, PNG ou WebP, até 2 MB.</p>
</div>
<script>
    (() => {
        const formatCpf = (input) => {
            const digits = input.value.replace(/\D/g, '').slice(0, 11);
            input.value = digits.replace(/^(\d{3})(\d)/, '$1.$2')
                .replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3')
                .replace(/(\.\d{3})(\d)/, '$1$2')
                .replace(/(\.\d{3}\.\d{3})(\d)/, '$1-$2');
        };
        document.querySelectorAll('[data-driver-cpf]').forEach((input) => {
            input.addEventListener('input', () => formatCpf(input));
            formatCpf(input);
        });
    })();
</script>
