<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Trip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'in:A,B,C,D,E,AB,AC,AD,AE'],
            'sort' => ['nullable', 'in:asc,desc'],
        ]);
        $query = Driver::query();
        if (! empty($filters['q'])) {
            $term = '%'.mb_strtolower($filters['q']).'%';
            $query->where(fn ($query) => $query->whereRaw('LOWER(name) LIKE ?', [$term])
                ->orWhereRaw('LOWER(email) LIKE ?', [$term])
                ->orWhereRaw('LOWER(registration_number) LIKE ?', [$term]));
        }
        if (! empty($filters['category'])) {
            $query->where('cnh_category', $filters['category']);
        }
        $drivers = $query->orderBy('name', $filters['sort'] ?? 'asc')->paginate(12)->withQueryString();

        return view('drivers.index', compact('drivers'));
    }

    public function create(): View
    {
        return view('drivers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateDriver($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('driver-photos', 'local');
        }
        try {
            Driver::create($data);
        } catch (\Throwable $exception) {
            if (isset($data['photo_path'])) Storage::disk('local')->delete($data['photo_path']);
            throw $exception;
        }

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
        $data = $this->validateDriver($request, $driver);
        $oldPhoto = $driver->photo_path;
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('driver-photos', 'local');
        }
        try {
            $driver->update($data);
        } catch (\Throwable $exception) {
            if (isset($data['photo_path'])) Storage::disk('local')->delete($data['photo_path']);
            throw $exception;
        }
        if (isset($data['photo_path']) && $oldPhoto) Storage::disk('local')->delete($oldPhoto);

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Motorista atualizado com sucesso.');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        if (Trip::where('driver_id', $driver->id)->exists()) {
            return back()->withErrors(['driver' => 'Este motorista está vinculado a uma viagem e não pode ser excluído.']);
        }
        $photo = $driver->photo_path;
        $driver->delete();
        if ($photo) Storage::disk('local')->delete($photo);

        return redirect()
            ->route('drivers.index')
            ->with('success', 'Motorista excluído com sucesso.');
    }

    public function photo(Driver $driver)
    {
        abort_unless($driver->photo_path && Storage::disk('local')->exists($driver->photo_path), 404);

        return Storage::disk('local')->response($driver->photo_path, null, ['Cache-Control' => 'private, no-store']);
    }

    public function updatePhoto(Request $request, Driver $driver): RedirectResponse
    {
        $request->validate(['photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']]);
        $oldPhoto = $driver->photo_path;
        $path = $request->file('photo')->store('driver-photos', 'local');
        try {
            $driver->update(['photo_path' => $path]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }
        if ($oldPhoto) Storage::disk('local')->delete($oldPhoto);

        return redirect()->route('drivers.index')->with('success', 'Foto atualizada com sucesso.');
    }

    private function validateDriver(
        Request $request,
        ?Driver $driver = null
    ): array {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:50'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'rg' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'address_number' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'size:2'],
            'postal_code' => ['nullable', 'string', 'max:12'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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

        unset($data['photo']);

        return $data;
    }
}
