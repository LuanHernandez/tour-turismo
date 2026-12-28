@php
    $restoreDriverId = filter_var(old('driver_id'), FILTER_VALIDATE_INT);
    $restoreDriverDrawer = $errors->any() && old('driver_drawer')
        ? ['id' => $restoreDriverId ?: null, 'action' => $restoreDriverId ? route('drivers.update', $restoreDriverId) : route('drivers.store')]
        : null;
@endphp
<dialog id="driver-drawer" class="fixed inset-y-0 right-0 left-auto m-0 h-dvh max-h-none w-full max-w-[430px] bg-[#FFFFFF] p-0 text-[#383838] shadow-[-6px_0_18px_rgba(0,0,0,0.12)] backdrop:bg-black/15">
    <div class="flex h-full flex-col p-6">
        <header class="mb-5 grid grid-cols-[1fr_auto_1fr] items-center">
            <button type="button" data-close-driver aria-label="Fechar" class="col-start-1 row-start-1 justify-self-start p-2 text-gray-400">
                @include('partials.panel-icon', ['name' => 'close'])
            </button>
            <h2 id="driver-drawer-title" class="col-start-2 row-start-1 text-center text-lg font-semibold">Motorista</h2>
            <form id="driver-delete" method="POST" hidden class="col-start-3 row-start-1 justify-self-end" onsubmit="return confirm('Excluir este motorista?')">
                @csrf
                @method('DELETE')
                <button type="submit" aria-label="Deletar motorista" class="p-2 text-gray-400">
                    @include('partials.panel-icon', ['name' => 'delete'])
                </button>
            </form>
        </header>
        <div class="relative min-h-0 flex-1">
        <div id="driver-panel-scroll" tabindex="0" class="driver-panel-scroll h-full overflow-y-auto pr-3">
            <section id="driver-profile" hidden>
                <h3 class="font-medium">Foto de perfil</h3>
                <div class="my-4 flex flex-col items-center gap-3">
                    <img id="driver-profile-photo" alt="Foto do motorista" class="h-28 w-28 rounded-full object-cover" hidden>
                    <span id="driver-profile-initial" class="flex h-28 w-28 items-center justify-center rounded-full bg-[#593E75] text-3xl text-white"></span>
                    <form id="driver-photo-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <label class="cursor-pointer text-sm text-[#593E75] underline">
                            Atualizar foto
                            <input id="driver-photo-update" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="sr-only">
                        </label>
                    </form>
                </div>
                <div id="driver-profile-data" class="grid gap-6"></div>
            </section>
            <form id="driver-drawer-form" method="POST" enctype="multipart/form-data" hidden>
                @csrf
                <input id="driver-drawer-method" type="hidden" name="_method" value="PUT" disabled>
                <input type="hidden" name="driver_drawer" value="1">
                <input id="driver-drawer-id" type="hidden" name="driver_id" value="{{ $restoreDriverId }}">
                @if ($errors->any() && old('driver_drawer'))
                    <div class="mb-4 rounded bg-red-100 p-3 text-sm text-red-800" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                @include('drivers.fields', ['driver' => null, 'drawer' => true])
                <div class="mt-6 grid gap-2">
                    <button type="submit" class="rounded bg-[#593E75] px-4 py-2 text-white">Salvar motorista</button>
                    <button type="button" data-close-driver class="rounded border border-gray-500 px-4 py-2">Cancelar</button>
                </div>
            </form>
        </div>
        <div id="driver-scroll-track" class="absolute inset-y-0 right-0 w-3" hidden>
            <div id="driver-scroll-thumb" role="scrollbar" tabindex="0" aria-label="Rolagem do painel"
                 aria-controls="driver-panel-scroll" aria-orientation="vertical" aria-valuemin="0" aria-valuemax="100"
                 class="absolute right-0 w-[6px] touch-none rounded-full bg-[#E5E5E5]"></div>
        </div>
        </div>
    </div>
</dialog>
<script>
    (() => {
        const dialog = document.getElementById('driver-drawer');
        if (!dialog || typeof dialog.showModal !== 'function') return;
        const form = document.getElementById('driver-drawer-form');
        const profile = document.getElementById('driver-profile');
        const method = document.getElementById('driver-drawer-method');
        const id = document.getElementById('driver-drawer-id');
        const title = document.getElementById('driver-drawer-title');
        const createAction = @js(route('drivers.store'));
        const scroll = document.getElementById('driver-panel-scroll');
        const track = document.getElementById('driver-scroll-track');
        const thumb = document.getElementById('driver-scroll-thumb');
        const updateScroll = () => {
            const max = scroll.scrollHeight - scroll.clientHeight;
            track.hidden = max <= 0;
            if (max <= 0) return;
            const height = Math.max(24, scroll.clientHeight * scroll.clientHeight / scroll.scrollHeight);
            const travel = scroll.clientHeight - height;
            thumb.style.height = height + 'px';
            thumb.style.top = (travel * scroll.scrollTop / max) + 'px';
            thumb.setAttribute('aria-valuenow', Math.round(100 * scroll.scrollTop / max));
        };
        scroll.addEventListener('scroll', updateScroll);
        const observer = new ResizeObserver(updateScroll);
        observer.observe(scroll);
        Array.from(scroll.children).forEach((child) => observer.observe(child));
        let drag = null;
        thumb.addEventListener('pointerdown', (event) => {
            drag = { y: event.clientY, scrollTop: scroll.scrollTop };
            thumb.setPointerCapture(event.pointerId);
        });
        thumb.addEventListener('pointermove', (event) => {
            if (!drag) return;
            const travel = scroll.clientHeight - thumb.offsetHeight;
            if (travel > 0) scroll.scrollTop = drag.scrollTop + (event.clientY - drag.y) * (scroll.scrollHeight - scroll.clientHeight) / travel;
        });
        const stopDrag = () => { drag = null; };
        thumb.addEventListener('pointerup', stopDrag);
        thumb.addEventListener('pointercancel', stopDrag);
        thumb.addEventListener('lostpointercapture', stopDrag);
        thumb.addEventListener('keydown', (event) => {
            const steps = { ArrowUp: -40, ArrowDown: 40, PageUp: -scroll.clientHeight, PageDown: scroll.clientHeight };
            if (event.key in steps) {
                event.preventDefault();
                scroll.scrollTop += steps[event.key];
            }
        });
        let selected;
        const fields = {
            name: 'Nome completo', email: 'E-mail', birth_date: 'Data de nascimento',
            registration_number: 'Matrícula', cpf: 'CPF', rg: 'RG', cnh_number: 'Número da CNH',
            cnh_category: 'Categoria da CNH', cnh_expires_at: 'Validade da CNH',
            address: 'Logradouro', address_number: 'Número', city: 'Cidade', state: 'UF', postal_code: 'CEP',
            address_complement: 'Complemento', reference_point: 'Ponto de referência', phone: 'Telefone'
        };
        const show = () => {
            if (!dialog.open) dialog.showModal();
            scroll.scrollTop = 0;
            requestAnimationFrame(updateScroll);
        };
        const edit = (data = null, restore = false) => {
            selected = data;
            profile.hidden = true;
            form.hidden = false;
            title.textContent = data?.id ? 'Motorista' : 'Novo motorista';
            form.action = data?.update || data?.action || createAction;
            method.disabled = !data?.id;
            id.value = data?.id || '';
            setDelete(data);
            form.elements.photo.required = !data?.photo && !data?.id;
            if (!restore) {
                Object.keys(fields).forEach((key) => { form.elements[key].value = data?.[key] || ''; });
                form.elements.cpf.dispatchEvent(new Event('input', { bubbles: true }));
                form.elements.photo.value = '';
            }
            show();
        };
        const formatProfileValue = (key, value) => {
            const digits = String(value).replace(/\D/g, '');
            if (key === 'cpf' && digits.length === 11) {
                return digits.replace(/^(\d{3})(\d{3})(\d{3})(\d{2})$/, '$1.$2.$3-$4');
            }
            if (key === 'phone' && [10, 11].includes(digits.length)) {
                return digits.replace(/^(\d{2})(\d{4,5})(\d{4})$/, '($1) $2-$3');
            }
            return value;
        };
        const view = (data) => {
            selected = data;
            form.hidden = true;
            profile.hidden = false;
            title.textContent = 'Motorista';
            const list = document.getElementById('driver-profile-data');
            list.replaceChildren();
            const groups = {
                'Dados pessoais': ['name', 'birth_date', 'cpf', 'rg'],
                'Endereço': ['postal_code', 'address', 'address_number', 'city_state'],
                'Contato': ['email', 'phone']
            };
            const profileLabels = { name: 'Nome', address: 'Endereço', city_state: 'Cidade/Estado' };
            Object.entries(groups).forEach(([group, keys]) => {
                const section = document.createElement('section');
                const heading = document.createElement('button');
                heading.type = 'button';
                heading.className = 'mb-2 flex items-center gap-2 font-medium';
                heading.textContent = group;
                const icon = document.createElement('img');
                icon.src = @js(asset('images/figma/editar-icone.svg'));
                icon.alt = '';
                icon.className = 'h-[18px] w-[18px] opacity-50 grayscale';
                heading.append(icon);
                heading.setAttribute('aria-label', 'Editar ' + group);
                heading.addEventListener('click', () => edit(data));
                section.append(heading);
                keys.forEach((key) => {
                    const row = document.createElement('p');
                    let value = data[key] || 'Não informado';
                    if (data[key] && ['cpf', 'phone'].includes(key)) value = formatProfileValue(key, data[key]);
                    if (key === 'city_state') value = [data.city, data.state].filter(Boolean).join(' / ') || 'Não informado';
                    if (data[key] && ['birth_date', 'cnh_expires_at'].includes(key)) value = data[key].split('-').reverse().join('/');
                    row.className = 'mb-1 text-sm text-gray-500';
                    row.textContent = (profileLabels[key] || fields[key]) + ': ' + value;
                    section.append(row);
                });
                list.append(section);
            });
            const photo = document.getElementById('driver-profile-photo');
            photo.hidden = !data.photo;
            if (data.photo) photo.src = data.photo;
            else photo.removeAttribute('src');
            document.getElementById('driver-profile-initial').hidden = Boolean(data.photo);
            document.getElementById('driver-profile-initial').textContent = data.name?.charAt(0).toUpperCase() || '';
            document.getElementById('driver-photo-form').action = data.photo_update;
            setDelete(data);
            show();
        };
        function setDelete(data) {
            const deletion = document.getElementById('driver-delete');
            deletion.hidden = !data?.delete;
            if (data?.delete) deletion.action = data.delete;
        }
        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-driver-create], [data-driver-profile], [data-driver-edit]');
            if (trigger) {
                event.preventDefault();
                const data = trigger.dataset.driver ? JSON.parse(trigger.dataset.driver) : null;
                document.querySelectorAll('[data-driver-menu][open]').forEach((menu) => menu.open = false);
                if (trigger.hasAttribute('data-driver-profile')) view(data);
                else edit(data);
            }
            if (event.target.closest('[data-close-driver]')) dialog.close();
            document.querySelectorAll('[data-driver-menu][open]').forEach((menu) => {
                if (!menu.contains(event.target)) menu.open = false;
            });
        });
        document.getElementById('driver-photo-update').addEventListener('change', (event) => {
            if (event.target.files.length) event.target.form.requestSubmit();
        });
        const restore = @js($restoreDriverDrawer);
        if (restore) edit(restore, true);
    })();
</script>
