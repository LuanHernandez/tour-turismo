<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'in:asc,desc'],
        ]);
        $query = Vehicle::query();
        if (! empty($filters['q'])) {
            $term = '%'.mb_strtolower($filters['q']).'%';
            $query->where(fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$term])
                ->orWhereRaw('LOWER(prefix) LIKE ?', [$term])
                ->orWhereRaw('LOWER(plate) LIKE ?', [$term])
                ->orWhereRaw('LOWER(model) LIKE ?', [$term])
                ->orWhereRaw('LOWER(chassis) LIKE ?', [$term]));
        }
        if (! empty($filters['type'])) $query->where('vehicle_type', $filters['type']);
        $vehicles = $query->orderBy('prefix', $filters['sort'] ?? 'asc')->paginate(10)->withQueryString();
        $types = Vehicle::distinct()->orderBy('vehicle_type')->pluck('vehicle_type');

        return view('vehicles.index', compact('vehicles', 'types'));
    }

    public function create(): View
    {
        return view('vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVehicle($request);
        DB::transaction(function () use ($data) {
            $counter = DB::table('vehicle_prefix_counters')->where('id', 1)->lockForUpdate()->first();
            $next = $counter->last_number + 1;
            DB::table('vehicle_prefix_counters')->where('id', 1)->update(['last_number' => $next]);
            Vehicle::create($data + ['prefix' => (string) $next]);
        });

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
        if (Trip::where('vehicle_id', $vehicle->id)->exists()) {
            return back()->withErrors(['vehicle' => 'Este veículo está vinculado a uma viagem e não pode ser excluído.']);
        }
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Veículo excluído com sucesso.');
    }

    private function validateVehicle(
        Request $request,
        ?Vehicle $vehicle = null
    ): array {
        if ($request->boolean('amenities_present') && ! $request->has('amenities')) {
            $request->merge(['amenities' => []]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plate' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vehicles')->ignore($vehicle),
            ],
            'model' => ['required', 'string', 'max:255'],
            'chassis' => ['nullable', 'string', 'max:255'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'seat_type' => ['nullable', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['string', 'max:100'],
        ]);

        if (isset($data['amenities'])) {
            $data['amenities'] = array_values(array_filter(
                $data['amenities'],
                fn ($amenity) => ! Vehicle::isRetiredAmenity($amenity)
            ));
        }

        return $data;
    }
}
