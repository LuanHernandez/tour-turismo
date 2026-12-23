<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::orderBy('name')->paginate(10);

        return view('vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Vehicle::create($this->validateVehicle($request));

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Veículo cadastrado com sucesso.');
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($this->validateVehicle($request, $vehicle));

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Veículo atualizado com sucesso.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Veículo excluído com sucesso.');
    }

    private function validateVehicle(
        Request $request,
        ?Vehicle $vehicle = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'prefix' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vehicles')->ignore($vehicle),
            ],
            'plate' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vehicles')->ignore($vehicle),
            ],
            'model' => ['required', 'string', 'max:255'],
            'chassis' => ['nullable', 'string', 'max:255'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'company' => ['nullable', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['string', 'max:100'],
        ]);
    }
}