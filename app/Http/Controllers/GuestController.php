<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GuestController extends Controller
{
    /**
     * Mostrar el padrón de invitados.
     */
    public function index(Request $request)
    {
        $query = Guest::query();

        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->where('guest_code', 'like', "%{$search}%")
                    ->orWhere('paternal_surname', 'like', "%{$search}%")
                    ->orWhere('maternal_surname', 'like', "%{$search}%")
                    ->orWhere('first_names', 'like', "%{$search}%");
            });
        }

        $guests = $query
            ->orderBy('paternal_surname')
            ->orderBy('maternal_surname')
            ->orderBy('first_names')
            ->get();

        $totalAttendancesToday = GuestAttendance::where('status', 'valid')
            ->whereDate('attended_at', today())
            ->count();

        return view('guests.index', compact(
            'guests',
            'search',
            'totalAttendancesToday'
        ));
    }

    /**
     * Mostrar el formulario de registro de invitados.
     */
    public function create()
    {
        return view('guests.create');
    }

    public function show(Guest $guest)
    {
        $guest->load([
            'relationships.kinshipType',
            'relatedRelationships.relatedGuest',
            'attendances',
            'cycles',
            'changeHistories.user',
        ]);

        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'paternal_surname' => ['required', 'string', 'max:100'],
            'maternal_surname' => ['nullable', 'string', 'max:100'],
            'first_names' => ['required', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'sex' => ['nullable', 'in:Masculino,Femenino'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $guest) {
            foreach ($validated as $field => $newValue) {
                $oldValue = $guest->getRawOriginal($field);

                if ($field === 'birth_date' && $oldValue !== null) {
                    $oldValue = \Illuminate\Support\Carbon::parse($oldValue)->format('Y-m-d');
                }

                if ($newValue === '') {
                    $newValue = null;
                }

                if ($oldValue != $newValue) {
                    $guest->changeHistories()->create([
                        'user_id' => auth()->id(),
                        'field_name' => $field,
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                    ]);
                }
            }

            $guest->update($validated);
        });

        return redirect()
            ->route('guests.show', $guest)
            ->with('success', 'Ficha actualizada correctamente.');
    }

    public function changeStatus(Guest $guest)
    {
        $guest->update([
            'is_active' => !$guest->is_active,
        ]);

        return redirect()
            ->route('guests.show', $guest)
            ->with(
                'success',
                $guest->is_active
                    ? 'Invitado activado correctamente.'
                    : 'Invitado desactivado correctamente.'
            );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paternal_surname' => ['required', 'string', 'max:100'],
            'maternal_surname' => ['nullable', 'string', 'max:100'],
            'first_names' => ['required', 'string', 'max:150'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'sex' => ['nullable', 'in:Masculino,Femenino'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $possibleDuplicates = Guest::query()
            ->where('paternal_surname', $validated['paternal_surname'])
            ->where('first_names', $validated['first_names'])
            ->when(
                !empty($validated['maternal_surname']),
                fn ($query) => $query->where('maternal_surname', $validated['maternal_surname']),
                fn ($query) => $query->whereNull('maternal_surname')
            )
            ->get();

        if ($possibleDuplicates->isNotEmpty() && !$request->boolean('confirm_duplicate')) {
            return view('guests.confirm-duplicate', [
                'matches' => $possibleDuplicates,
                'data' => $validated,
            ]);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $guest = Guest::create([
                ...$validated,
                'guest_code' => 'TEMP-' . \Illuminate\Support\Str::random(10),
                'is_active' => true,
            ]);

            $guest->update([
                'guest_code' => 'G-' . str_pad((string) $guest->id, 4, '0', STR_PAD_LEFT),
            ]);
        });

        return redirect()
            ->route('guests.index')
            ->with('success', 'Invitado registrado correctamente.');
    }
}
