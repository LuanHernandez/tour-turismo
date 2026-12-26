<dialog id="user-drawer"
class="fixed inset-y-0 right-0 left-auto m-0 h-dvh max-h-none w-full max-w-[430px] bg-[#FFFFFF] p-0 text-[#383838] shadow-[-6px_0_18px_rgba(0,0,0,0.12)] backdrop:bg-black/15">
    <div class="flex h-full flex-col px-7 py-5">
        <header class="mb-8 grid grid-cols-[1fr_auto_1fr] items-center">
            <button type="button" data-drawer-close aria-label="Fechar"
                    class="justify-self-start p-2 text-gray-400">
                @include('partials.panel-icon', ['name' => 'close'])
            </button>
            <h2 class="text-lg font-semibold">Usuário</h2>
            <form id="drawer-delete" method="POST" class="justify-self-end"
                  onsubmit="return confirm('Excluir este usuário permanentemente?')">
                @csrf
                @method('DELETE')
                <button id="drawer-delete-button" type="submit" disabled aria-label="Deletar usuário"
                        title="Disponível ao editar um usuário" class="p-2 text-gray-400 disabled:opacity-50">
                    @include('partials.panel-icon', ['name' => 'delete'])
                </button>
            </form>
        </header>
        <form id="drawer-form" method="POST" class="flex min-h-0 flex-1 flex-col">
            @csrf
            <input id="drawer-method" type="hidden" name="_method" value="PUT" disabled>
            <input type="hidden" name="drawer_open" value="1">
            <input id="drawer-user-id" type="hidden" name="drawer_user_id">
            <div class="grid gap-5">
                <div>
                    <label for="drawer-name" class="mb-2 block text-sm">Nome completo:</label>
                    <input id="drawer-name" name="name" required maxlength="255" autocomplete="name"
                           class="w-full rounded border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label for="drawer-email" class="mb-2 block text-sm">E-mail:</label>
                    <input id="drawer-email" name="email" type="email" required maxlength="255" autocomplete="email"
                           class="w-full rounded border border-gray-300 px-3 py-2">
                </div>
                <div>
                    <label for="drawer-password" class="mb-2 block text-sm">Senha provisória:</label>
                    <input id="drawer-password" name="password" type="password" minlength="8" autocomplete="new-password"
                           class="w-full rounded border border-gray-300 px-3 py-2">
                </div>
                <div id="drawer-confirmation-field">
                    <label for="drawer-confirmation" class="mb-2 block text-sm">Confirmar senha:</label>
                    <input id="drawer-confirmation" name="password_confirmation" type="password" minlength="8"
                           autocomplete="new-password" class="w-full rounded border border-gray-300 px-3 py-2">
                </div>
            </div>
            @if ($errors->any() && old('drawer_open'))
                <div class="mt-4 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <footer class="mt-auto grid gap-3 pt-6">
                <button type="submit" class="rounded bg-[#593E75] px-4 py-2 text-white">Finalizar cadastro</button>
                <button type="button" data-drawer-close class="rounded border border-gray-600 px-4 py-2">Cancelar</button>
            </footer>
        </form>
    </div>
</dialog>

@php
    $restoreId = filter_var(old('drawer_user_id'), FILTER_VALIDATE_INT);
    $restoreDrawer = $errors->any() && old('drawer_open') ? [
        'id' => $restoreId ?: '',
        'name' => old('name'),
        'email' => old('email'),
        'action' => $restoreId ? route('users.update', $restoreId) : route('users.store'),
        'delete' => $restoreId && auth()->id() !== $restoreId ? route('users.destroy', $restoreId) : '',
    ] : null;
@endphp
<script>
    (() => {
        const drawer = document.getElementById('user-drawer');
        if (!drawer || typeof drawer.showModal !== 'function') return;
        const form = document.getElementById('drawer-form');
        const deletion = document.getElementById('drawer-delete');
        const field = (name) => document.getElementById('drawer-' + name);
        const open = (data) => {
            const editing = Boolean(data.id);
            form.action = data.action;
            field('method').disabled = !editing;
            field('user-id').value = data.id || '';
            field('name').value = data.name || '';
            field('email').value = data.email || '';
            field('password').value = '';
            field('confirmation').value = '';
            field('password').required = !editing;
            field('confirmation').required = !editing;
            field('confirmation').disabled = editing;
            field('confirmation-field').hidden = editing;
            const deleteButton = field('delete-button');
            deleteButton.disabled = !data.delete;
            deleteButton.title = data.delete ? 'Deletar usuário' : 'Disponível ao editar outro usuário';
            if (data.delete) deletion.action = data.delete;
            drawer.showModal();
            field('name').focus();
        };
        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-user-drawer]');
            if (!trigger) return;
            event.preventDefault();
            open({
                id: trigger.dataset.id,
                name: trigger.dataset.name,
                email: trigger.dataset.email,
                action: trigger.dataset.action,
                delete: trigger.dataset.delete
            });
        });
        drawer.querySelectorAll('[data-drawer-close]').forEach((button) => {
            button.addEventListener('click', () => drawer.close());
        });
        drawer.addEventListener('click', (event) => {
            if (event.target === drawer) drawer.close();
        });
        const restore = @js($restoreDrawer);
        if (restore) open(restore);
    })();
</script>
