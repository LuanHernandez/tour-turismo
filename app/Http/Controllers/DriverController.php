<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(): View
    {
        $drivers = Driver::orderBy('name')->paginate(10);

        return view('drivers.index', compact('drivers'));
    }

    public function create(): View
    {
        return view('drivers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Driver::create($this->validateDriver($request));

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Motorista cadastrado com sucesso.');
    }

    public function edit(Driver $driver): View
    {
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $driver->update($this->validateDriver($request, $driver));

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Motorista atualizado com sucesso.');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $driver->delete();

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Motorista excluído com sucesso.');
    }

    private function validateDriver(
        Request $request,
        ?Driver $driver = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:50'],
            'cpf' => [
                'required',
                'string',
                'max:14',
                Rule::unique('drivers')->ignore($driver),
            ],
            'cnh_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('drivers')->ignore($driver),
            ],
            'cnh_category' => ['required', 'in:A,B,C,D,E,AB,AC,AD,AE'],
            'cnh_expires_at' => ['required', 'date'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);
    }
}
