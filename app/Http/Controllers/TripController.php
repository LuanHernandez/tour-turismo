<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TripController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:cancelled,in_progress,finished'],
        ]);

        $query = Trip::with(['vehicle', 'driver']);

        if (! empty($filters['q'])) {
            $term = '%'.mb_strtolower($filters['q']).'%';
            $query->where(function ($query) use ($term) {
                $query->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(origin) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(destination) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(trip_rule) LIKE ?', [$term])
                    ->orWhereHas('vehicle', fn ($vehicle) => $vehicle->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(prefix) LIKE ?', [$term]))
                    ->orWhereHas('driver', fn ($driver) => $driver->whereRaw('LOWER(name) LIKE ?', [$term]));
            });
        }

        if ($status = $filters['status'] ?? null) {
            $query->where(function ($query) use ($status) {
                $query->where('status', $status);
                if ($status === 'in_progress') {
                    $query->orWhereNull('status')->orWhere('status', 'scheduled');
                }
            });
        }

        $trips = $query
            ->orderByDesc('departure_at')
            ->paginate(10)
            ->withQueryString();

        return view('trips.index', compact('trips'));
    }

    public function create(): View
    {
        return view('trips.create', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        Trip::create($this->validateTrip($request));

        return redirect()
            ->route('trips.index')
            ->with('success', 'Viagem cadastrada com sucesso.');
    }

    public function edit(Trip $trip): View
    {
        return view('trips.edit', [
            'trip' => $trip,
            ...$this->formOptions(),
        ]);
    }

    public function update(Request $request, Trip $trip): RedirectResponse
    {
        $trip->update($this->validateTrip($request, $trip));

        return redirect()
            ->route('trips.index')
            ->with('success', 'Viagem atualizada com sucesso.');
    }

    public function destroy(Trip $trip): RedirectResponse
    {
        $trip->delete();

        return redirect()
            ->route('trips.index')
            ->with('success', 'Viagem excluída com sucesso.');
    }

    private function formOptions(): array
    {
        return [
            'vehicles' => Vehicle::orderBy('name')->get(),
            'drivers' => Driver::orderBy('name')->get(),
        ];
    }

    private function validateTrip(Request $request, ?Trip $trip = null): array
    {
        $price = $request->input('ticket_price');
        if (is_string($price) && preg_match('/^\d+(?:\.\d{3})*,\d{1,2}$/', $price)) {
            $request->merge(['ticket_price' => str_replace(',', '.', str_replace('.', '', $price))]);
        }

        if ($request->hasAny(['departure_date', 'departure_time'])) {
            $date = $request->input('departure_date');
            $time = $request->input('departure_time');
            $request->merge([
                'departure_at' => is_string($date) && is_string($time) ? $date.'T'.$time : null,
            ]);
        }

        if ($request->has('arrival_time')) {
            $parts = $request->validate([
                'departure_date' => ['required', 'date_format:Y-m-d'],
                'departure_time' => ['required', 'date_format:H:i'],
                'arrival_time' => ['nullable', 'date_format:H:i'],
            ], [
                'departure_date.required' => 'Informe a data de saída.',
                'departure_date.date_format' => 'Informe uma data de saída válida com quatro dígitos no ano.',
                'departure_time.required' => 'Informe o horário de saída.',
                'departure_time.date_format' => 'Informe um horário de saída válido.',
                'arrival_time.date_format' => 'Informe um horário de chegada válido.',
            ]);
            $arrival = null;
            if (! empty($parts['arrival_time'])) {
                if ($trip?->arrival_at && $trip->departure_at->format('Y-m-d') === $parts['departure_date']
                    && $trip->departure_at->format('H:i') === $parts['departure_time']
                    && $trip->arrival_at->format('H:i') === $parts['arrival_time']) {
                    $arrival = $trip->arrival_at;
                } else {
                    $arrival = Carbon::createFromFormat('!Y-m-d H:i', $parts['departure_date'].' '.$parts['arrival_time']);
                    if ($parts['arrival_time'] <= $parts['departure_time']) {
                        $arrival->addDay();
                    }
                }
            }
            $request->merge(['arrival_at' => $arrival?->format('Y-m-d\TH:i')]);
        }

        $unchangedDeparture = $trip && $request->input('departure_at') === $trip->departure_at->format('Y-m-d\TH:i');

        $data = $request->validate([
            'status' => ['required', 'in:cancelled,in_progress,finished'],
            'name' => ['required', 'string', 'max:255'],
            'trip_rule' => ['required', 'string', 'max:255'],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'departure_at' => [
    'required',
    'date_format:Y-m-d\TH:i',
            ...($unchangedDeparture || $request->input('status') === 'finished'
                ? []
                : ['after_or_equal:'.now()->startOfMinute()->toDateTimeString()]),
    'before_or_equal:2099-12-31 23:59',
],
'arrival_at' => [
    'nullable',
    'date_format:Y-m-d\TH:i',
    'after:departure_at',
    'before_or_equal:2099-12-31 23:59',
],
            'ticket_price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'passenger_count' => ['required', 'integer', 'min:1'],
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
        ], [
            'departure_at.required' => 'Informe a data e o horário de saída.',
            'departure_at.date_format' => 'Informe uma data e horário de saída válidos.',
            'departure_at.after_or_equal' => 'A data e o horário de saída devem ser iguais ou posteriores ao momento atual.',
            'departure_at.before_or_equal' => 'A saída deve ocorrer até 31/12/2099.',
            'arrival_at.after' => 'O horário previsto de chegada deve ser posterior ao horário de saída.',
            'arrival_at.date_format' => 'Informe uma data e horário de chegada válidos.',
            'arrival_at.before_or_equal' => 'A chegada deve ocorrer até 31/12/2099.',
        ]);

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        $driver = Driver::findOrFail($data['driver_id']);
        $departureDate = Carbon::parse($data['departure_at'])->toDateString();
        $errors = [];

        if ($data['passenger_count'] > $vehicle->capacity) {
            $errors['passenger_count'] = 'A quantidade de passageiros excede a capacidade do veículo.';
        }

        if ($driver->cnh_expires_at->toDateString() < $departureDate) {
            $errors['driver_id'] = 'A CNH estará vencida na data da viagem.';
        }

        $vehicleType = str_replace(
    [' ', '-', '_'],
    '',
    Str::lower(Str::ascii(trim($vehicle->vehicle_type)))
);

$allowedCategories = match ($vehicleType) {
    'onibus', 'microonibus', 'onibusrodoviario', 'onibusurbano', 'microonibusrodoviario' => ['D', 'E', 'AD', 'AE'],

    'carro', 'automovel' => [
        'B', 'C', 'D', 'E', 'AB', 'AC', 'AD', 'AE',
    ],

    'moto', 'motocicleta' => [
        'A', 'AB', 'AC', 'AD', 'AE',
    ],

    default => [],
};

        if ($allowedCategories === []) {
            $errors['vehicle_id'] = 'Tipo de veículo não reconhecido.';
        } elseif (! in_array($driver->cnh_category, $allowedCategories, true)) {
            $errors['driver_id'] = 'A CNH do motorista não é compatível com o veículo.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }
}
