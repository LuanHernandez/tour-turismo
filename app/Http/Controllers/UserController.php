<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
{
    $filters = $request->validate([
        'q' => ['nullable', 'string', 'max:100'],
        'sort' => ['nullable', 'in:name_asc,name_desc,newest'],
    ]);

    $query = User::query();

    if (! empty($filters['q'])) {
        $search = $filters['q'];

        $query->where(function ($query) use ($search) {
            $term = '%'.mb_strtolower($search).'%';

            $query->whereRaw('LOWER(name) LIKE ?', [$term])
                ->orWhereRaw('LOWER(email) LIKE ?', [$term]);
        });
    }

    match ($filters['sort'] ?? 'name_asc') {
        'name_desc' => $query->orderByDesc('name'),
        'newest' => $query->orderByDesc('id'),
        default => $query->orderBy('name'),
    };

    $users = $query->paginate(10)->withQueryString();

    return view('users.index', compact('users'));
}

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateUser($request);

        $data['password'] = Hash::make($data['password']);
        $data['must_change_password'] = true;

        $user = new User();
$user->forceFill($data)->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Administrador cadastrado com sucesso.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validateUser($request, $user);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
            $data['must_change_password'] = true;
        } else {
            unset($data['password']);
        }

        $user->forceFill($data)->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Administrador atualizado com sucesso.');
    }

    public function block(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->withErrors(['user' => 'Você não pode bloquear sua própria conta.']);
        }

        $user->forceFill(['is_blocked' => true])->save();

        return redirect()->route('users.index')
            ->with('success', 'Usuário bloqueado com sucesso.');
    }

    public function unblock(User $user): RedirectResponse
    {
        $user->forceFill(['is_blocked' => false])->save();

        return redirect()->route('users.index')
            ->with('success', 'Usuário desbloqueado com sucesso.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'user' => 'Você não pode excluir sua própria conta.',
            ]);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Administrador excluído com sucesso.');
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user),
            ],
            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                'min:8',
                ...($user ? [] : ['confirmed']),
            ],
        ], [
            'password.confirmed' => 'A confirmação de senha não coincide com a senha informada.',
        ]);
    }
}
