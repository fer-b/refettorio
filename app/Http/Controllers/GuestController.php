<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\KinshipType;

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

        $guests->each(function ($guest) {
            $guest->attended_today = $guest->attendances()
                ->where('status', 'valid')
                ->whereDate('attended_at', today())
                ->exists();
        });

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
            'relationships.relatedGuest',
            'relationships.kinshipType',
            'relatedRelationships.guest',
            'relatedRelationships.kinshipType',
            'attendances.user',
            'cycles.attendances',
            'changeHistories.user',
        ]);

        $kinshipTypes = KinshipType::where('is_active', true)
            ->orderBy('name')
            ->get();

        $guests = Guest::where('id', '!=', $guest->id)
            ->where('is_active', true)
            ->orderBy('paternal_surname')
            ->orderBy('maternal_surname')
            ->orderBy('first_names')
            ->get();

        return view('guests.show', compact('guest', 'kinshipTypes', 'guests'));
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

    public function kinshipTypes()
    {
        $kinshipTypes = KinshipType::orderBy('name')->get();

        return view('guests.kinship-types', compact('kinshipTypes'));
    }

    public function storeKinshipType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:kinship_types,name',
        ]);

        KinshipType::create([
            'name' => $validated['name'],
            'is_active' => true,
        ]);

        return redirect()->route('guests.kinship-types')
            ->with('success', 'Parentesco agregado correctamente.');
    }

    public function changeKinshipTypeStatus(KinshipType $kinshipType)
    {
        $kinshipType->update([
            'is_active' => ! $kinshipType->is_active,
        ]);

        return redirect()->route('guests.kinship-types')
            ->with('success', 'Estado del parentesco actualizado correctamente.');
    }

    public function storeRelationship(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'related_guest_id' => 'required|exists:guests,id|different:guest_id',
            'kinship_type_id' => 'required|exists:kinship_types,id',
        ]);

        if ($guest->id == $validated['related_guest_id']) {
            return back()->withErrors([
                'related_guest_id' => 'Un invitado no puede relacionarse consigo mismo.',
            ])->withInput();
        }

        if (! KinshipType::where('id', $validated['kinship_type_id'])
            ->where('is_active', true)
            ->exists()) {
            return back()->withErrors([
                'kinship_type_id' => 'El parentesco seleccionado no está activo.',
            ])->withInput();
        }

        $exists = $guest->relationships()
            ->where('related_guest_id', $validated['related_guest_id'])
            ->where('kinship_type_id', $validated['kinship_type_id'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'related_guest_id' => 'Esta relación familiar ya está registrada.',
            ])->withInput();
        }

        $guest->relationships()->create($validated);

        return back()->with('success', 'Relación familiar registrada correctamente.');
    }

    
    public function storeAttendance(Guest $guest)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($guest) {
            $today = now()->toDateString();

            // Evitar más de una asistencia válida por día.
            $alreadyAttended = $guest->attendances()
                ->whereDate('attended_at', $today)
                ->where('status', 'valid')
                ->exists();

            if ($alreadyAttended) {
                return back()->with('error', 'El invitado ya tiene una asistencia registrada hoy.');
            }

            // Obtener el ciclo más reciente.
            $cycle = $guest->cycles()
                ->orderByDesc('cycle_number')
                ->first();

            // Comprobar si todavía está en pausa.
            if ($cycle && $cycle->status === 'in_pause') {
                if ($cycle->pause_ends_at && $today <= $cycle->pause_ends_at->toDateString()) {
                    return back()->with('error', 'El invitado todavía se encuentra en su periodo de pausa.');
                }

                $cycle->update(['status' => 'pending']);
            }

            // Comprobar si el ciclo ya completó las 90 asistencias.
            if ($cycle && $cycle->status === 'active') {
                $totalAttendances = $cycle->attendances()
                    ->where('status', 'valid')
                    ->count();

                if ($totalAttendances >= 90) {
                    $cycle->update([
                        'status' => 'in_pause',
                        'completed_at' => $today,
                        'pause_ends_at' => now()->addDays(30)->toDateString(),
                    ]);

                    return back()->with('error', 'El invitado completó sus 90 asistencias y comenzó su periodo de pausa.');
                }
            }

            // Crear un nuevo ciclo si no existe o terminó la pausa.
            if (! $cycle || $cycle->status === 'pending') {
                $cycle = $guest->cycles()->create([
                    'cycle_number' => ($guest->cycles()->max('cycle_number') ?? 0) + 1,
                    'started_at' => $today,
                    'status' => 'active',
                ]);
            }

            // Registrar asistencia.
            $cycle->attendances()->create([
                'guest_id' => $guest->id,
                'user_id' => auth()->id(),
                'attended_at' => now(),
                'status' => 'valid',
            ]);

            // Contar las asistencias válidas del ciclo.
            $totalAttendances = $cycle->attendances()
                ->where('status', 'valid')
                ->count();

            // Al llegar a 90 asistencias, iniciar pausa de 30 días.
            if ($totalAttendances >= 90) {
                $cycle->update([
                    'status' => 'in_pause',
                    'completed_at' => $today,
                    'pause_ends_at' => now()->addDays(30)->toDateString(),
                ]);
            }

            return back()->with('success', 'Asistencia registrada correctamente.');
        });
    }


    public function cancelAttendance(Request $request, Guest $guest, GuestAttendance $attendance)
    {
        if ($attendance->guest_id !== $guest->id) {
            abort(404);
        }

        if ($attendance->status !== 'valid') {
            return back()->with('error', 'Esta asistencia ya está cancelada.');
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:1000',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($guest, $attendance, $validated) {

            $oldStatus = $attendance->status;

            $attendance->update([
                'status' => 'cancelled',
                'modified_by' => auth()->id(),
                'cancelled_at' => now(),
                'cancellation_reason' => $validated['reason'] ?? null,
            ]);

            $attendance->histories()->create([
                'user_id' => auth()->id(),
                'action' => 'cancelled',
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'reason' => $validated['reason'] ?? null,
            ]);

            $cycle = $attendance->cycle;

            $validAttendances = $cycle->attendances()
                ->where('status', 'valid')
                ->count();

            if ($cycle->status === 'in_pause' && $validAttendances < 90) {
                $cycle->update([
                    'status' => 'active',
                    'completed_at' => null,
                    'pause_ends_at' => null,
                ]);
            }

            return back()->with('success', 'La asistencia fue cancelada correctamente.');
        });
    }

    public function updateAttendance(Request $request, Guest $guest, GuestAttendance $attendance)
    {
        if ($attendance->guest_id !== $guest->id) {
            abort(404);
        }

        if ($attendance->status !== 'valid') {
            return back()->with('error', 'No se puede corregir una asistencia cancelada.');
        }

        $validated = $request->validate([
            'attended_at' => ['required', 'date', 'before_or_equal:now'],
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($attendance, $validated) {
            $oldAttendedAt = $attendance->attended_at;

            $newAttendedAt = \Illuminate\Support\Carbon::parse($validated['attended_at']);

            if ($oldAttendedAt->equalTo($newAttendedAt)) {
                return back()->with('error', 'No se realizaron cambios en la fecha u hora.');
            }

            $duplicateAttendance = $attendance->guest->attendances()
                ->where('id', '!=', $attendance->id)
                ->where('status', 'valid')
                ->whereDate('attended_at', $newAttendedAt->toDateString())
                ->exists();

            if ($duplicateAttendance) {
                return back()->with('error', 'El invitado ya tiene una asistencia válida en esa fecha.');
            }

            $attendance->update([
                'attended_at' => $newAttendedAt,
                'modified_by' => auth()->id(),
            ]);

            $attendance->histories()->create([
                'user_id' => auth()->id(),
                'action' => 'corrected',
                'old_status' => $attendance->status,
                'new_status' => $attendance->status,
                'old_attended_at' => $oldAttendedAt,
                'new_attended_at' => $newAttendedAt,
            ]);

            return back()->with('success', 'La asistencia fue corregida correctamente.');
        });
    }
}
