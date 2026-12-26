@php
    $restoreVehicleId = filter_var(old('vehicle_id'), FILTER_VALIDATE_INT);
    $restoreVehicleDrawer = $errors->any() && old('vehicle_drawer')
        ? ['id' => $restoreVehicleId ?: null, 'action' => $restoreVehicleId ? route('vehicles.update', $restoreVehicleId) : route('vehicles.store')]
        : null;
@endphp
<dialog id="vehicle-drawer" class="fixed inset-y-0 right-0 left-auto m-0 h-dvh max-h-none w-full max-w-[430px] bg-[#FFFFFF] p-0 text-[#383838] shadow-[-6px_0_18px_rgba(0,0,0,0.12)] backdrop:bg-black/15">
    <div class="flex h-full flex-col p-6">
        <header class="mb-5 grid grid-cols-[1fr_auto_1fr] items-center">
            <button type="button" data-close-vehicle aria-label="Fechar" class="col-start-1 row-start-1 justify-self-start p-2 text-gray-400">
                @include('partials.panel-icon', ['name' => 'close'])
            </button>
            <h2 class="col-start-2 row-start-1 text-center text-lg font-semibold">Veículo</h2>
            <form id="vehicle-delete" method="POST" hidden class="col-start-3 row-start-1 justify-self-end" onsubmit="return confirm('Deletar este veículo?')">
                @csrf
                @method('DELETE')
                <button type="submit" aria-label="Deletar veículo" class="p-2 text-gray-400">
                    @include('partials.panel-icon', ['name' => 'delete'])
                </button>
            </form>
        </header>
        <div class="relative min-h-0 flex-1">
        <div id="vehicle-panel-scroll" tabindex="0" class="driver-panel-scroll h-full overflow-y-auto pr-3">
            <form id="vehicle-drawer-form" method="POST">
                @csrf
                <input type="hidden" name="vehicle_drawer" value="1">
                <input id="vehicle-drawer-id" type="hidden" name="vehicle_id" value="{{ $restoreVehicleId }}">
                <input id="vehicle-drawer-method" type="hidden" name="_method" value="PUT" disabled>
                @if ($errors->any() && old('vehicle_drawer'))
                    <div class="mb-4 rounded bg-red-100 p-3 text-sm text-red-800" role="alert">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                @include('vehicles.fields', ['vehicle' => null])
                <div class="mt-6 grid gap-2">
                    <button type="submit" class="rounded bg-[#593E75] px-4 py-2 text-white">Finalizar cadastro</button>
                    <button type="button" data-close-vehicle class="rounded border border-gray-500 px-4 py-2">Cancelar</button>
                </div>
            </form>
        </div>
        <div id="vehicle-scroll-track" class="absolute inset-y-0 right-0 w-3" hidden>
            <div id="vehicle-scroll-thumb" role="scrollbar" tabindex="0" aria-label="Rolagem do painel"
                 aria-controls="vehicle-panel-scroll" aria-orientation="vertical" aria-valuemin="0" aria-valuemax="100"
                 class="absolute right-0 w-[6px] touch-none rounded-full bg-[#E5E5E5]"></div>
        </div>
        </div>
    </div>
</dialog>
<script>
    (() => {
        const dialog = document.getElementById('vehicle-drawer');
        if (!dialog || typeof dialog.showModal !== 'function') return;
        const form = document.getElementById('vehicle-drawer-form');
        const method = document.getElementById('vehicle-drawer-method');
        const id = document.getElementById('vehicle-drawer-id');
        const deletion = document.getElementById('vehicle-delete');
        const scroll = document.getElementById('vehicle-panel-scroll');
        const track = document.getElementById('vehicle-scroll-track');
        const thumb = document.getElementById('vehicle-scroll-thumb');
        const updateScroll = () => {
            const max = scroll.scrollHeight - scroll.clientHeight;
            track.hidden = max <= 0;
            if (max <= 0) return;
            const height = Math.max(24, scroll.clientHeight * scroll.clientHeight / scroll.scrollHeight);
            thumb.style.height = height + 'px';
            thumb.style.top = ((scroll.clientHeight - height) * scroll.scrollTop / max) + 'px';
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
        ['pointerup', 'pointercancel', 'lostpointercapture'].forEach((event) => thumb.addEventListener(event, () => { drag = null; }));
        thumb.addEventListener('keydown', (event) => {
            const steps = { ArrowUp: -40, ArrowDown: 40, PageUp: -scroll.clientHeight, PageDown: scroll.clientHeight };
            if (event.key in steps) {
                event.preventDefault();
                scroll.scrollTop += steps[event.key];
            }
        });
        const createAction = @js(route('vehicles.store'));
        const fields = ['name', 'prefix', 'plate', 'model', 'chassis', 'capacity', 'vehicle_type', 'seat_type', 'year', 'company'];
        const open = (data = null, restore = false) => {
            form.action = data?.update || data?.action || createAction;
            method.disabled = !data?.id;
            id.value = data?.id || '';
            deletion.hidden = !data?.delete;
            if (data?.delete) deletion.action = data.delete;
            if (!restore) {
                const seat = form.elements.seat_type;
                if (data?.seat_type && !Array.from(seat.options).some((option) => option.value === data.seat_type)) {
                    seat.add(new Option(data.seat_type, data.seat_type));
                }
                fields.forEach((key) => { form.elements[key].value = data?.[key] ?? ''; });
                const amenities = [...(data?.amenities || [])];
                if (amenities.includes('Wi-Fi')) amenities.push('Internet');
                if (amenities.includes('Banheiro')) amenities.push('WC');
                form.querySelectorAll('input[name="amenities[]"]').forEach((input) => {
                    input.checked = amenities.includes(input.value);
                });
                const extra = document.getElementById('vehicle-extra-amenities');
                extra.replaceChildren();
                const known = Array.from(form.querySelectorAll('input[name="amenities[]"]')).map((input) => input.value);
                [...new Set(amenities)].filter((value) => !known.includes(value) && !['Wi-Fi', 'Banheiro'].includes(value)).forEach((value) => {
                    const label = document.createElement('label');
                    label.className = 'mt-2 flex items-center gap-2 text-sm';
                    const input = document.createElement('input');
                    input.type = 'checkbox';
                    input.name = 'amenities[]';
                    input.value = value;
                    input.checked = true;
                    label.append(input, document.createTextNode(value));
                    extra.append(label);
                });
            }
            if (!dialog.open) dialog.showModal();
            scroll.scrollTop = 0;
            requestAnimationFrame(updateScroll);
        };
        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-vehicle-create], [data-vehicle-edit]');
            if (trigger) {
                event.preventDefault();
                const data = trigger.dataset.vehicle ? JSON.parse(trigger.dataset.vehicle) : null;
                document.querySelectorAll('[data-vehicle-menu][open]').forEach((menu) => menu.open = false);
                open(data);
            }
            if (event.target.closest('[data-close-vehicle]')) dialog.close();
        });
        const restore = @js($restoreVehicleDrawer);
        if (restore) open(restore, true);
    })();
</script>
