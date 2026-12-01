@extends('layouts.app')

@section('title', 'Perfil del invitado | Refettorio')

@section('content')
<div class="mx-auto max-w-5xl px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('guests.index') }}"
           class="text-sm font-medium text-refettorio hover:underline">
            ← Volver al padrón
        </a>
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-gray-500">
                    ID interno: {{ $guest->guest_code }}
                </p>

                <h1 class="mt-1 text-2xl font-bold text-gray-900">
                    {{ $guest->first_names }}
                    {{ $guest->paternal_surname }}
                    {{ $guest->maternal_surname }}
                </h1>

                <span class="mt-3 inline-block rounded-full px-3 py-1 text-xs font-semibold
                    {{ $guest->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $guest->is_active ? 'Activo' : 'Inactivo' }}
                </span>

                <a href="{{ route('guests.edit', $guest) }}"
                  class="ml-5 inline-flex rounded-lg bg-refettorio px-5 py-2 text-sm font-semibold text-white hover:bg-refettorio-dark">
                    Editar ficha
                </a>

                <form method="POST" action="{{ route('guests.change-status', $guest) }}"
                      class="mt-3">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            onclick="return confirm('¿Deseas cambiar el estado de este invitado?')"
                            class="bg-red-600 rounded-lg border border-gray-300 px-5 py-2 text-sm font-semibold text-white hover:bg-red-800 mt-4 cursor-pointer">
                        {{ $guest->is_active ? 'Desactivar invitado' : 'Activar invitado' }}
                    </button>
                </form>

                <a href="{{ route('guests.incidents.create', $guest) }}"
                    class="mt-4 inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-100 transition">
                    Reportar incidencia
                </a>
            </div>
        </div>
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-5 text-lg font-semibold text-gray-800">
            Datos personales
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Fecha de nacimiento</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->birth_date?->format('d/m/Y') ?? 'No registrada' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Edad</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->age !== null ? $guest->age . ' años' : 'No registrada' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Sexo</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->sex ?? 'No especificado' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Teléfono</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->phone ?? 'No registrado' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Domicilio</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->address ?? 'No registrado' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Observaciones</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->observations ?? 'Sin observaciones' }}
                </p>
            </div>

        </div>
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-5 text-lg font-semibold text-gray-800">
            Contacto de emergencia
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Nombre</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->emergency_contact_name ?? 'No registrado' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Teléfono</p>
                <p class="font-medium text-gray-800">
                    {{ $guest->emergency_contact_phone ?? 'No registrado' }}
                </p>
            </div>
        </div>
    </div>

    
    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Relaciones familiares
        </h2>

        @forelse ($guest->relationships as $relationship)
            <p class="mb-2 text-sm text-gray-700">
                {{ $relationship->relatedGuest->first_names ?? '' }}
                {{ $relationship->relatedGuest->paternal_surname ?? '' }}
                — {{ $relationship->kinshipType->name ?? '' }}
            </p>
        @empty
            @if ($guest->relatedRelationships->isEmpty())
                <p class="text-sm text-gray-500">
                    No hay relaciones familiares registradas.
                </p>
            @endif
        @endforelse

        @foreach ($guest->relatedRelationships as $relationship)
            <p class="mb-2 text-sm text-gray-700">
                {{ $relationship->guest->first_names ?? '' }}
                {{ $relationship->guest->paternal_surname ?? '' }}
                — {{ $relationship->kinshipType->name ?? '' }}
            </p>
        @endforeach

        <div class="mt-6 border-t border-gray-200 pt-5">
            <h3 class="mb-4 font-semibold text-gray-800">
                Agregar familiar
            </h3>

            <form method="POST" action="{{ route('guests.relationships.store', $guest) }}"
                class="space-y-4">
                @csrf

                <div>
                    <label for="related_guest_id" class="block text-sm font-medium text-gray-700">
                        Invitado relacionado
                    </label>

                    <select name="related_guest_id" id="related_guest_id" required
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">Selecciona un invitado</option>

                        @foreach ($guests as $relatedGuest)
                            <option value="{{ $relatedGuest->id }}"
                                @selected(old('related_guest_id') == $relatedGuest->id)>
                                {{ $relatedGuest->paternal_surname }}
                                {{ $relatedGuest->maternal_surname }}
                                {{ $relatedGuest->first_names }}
                                ({{ $relatedGuest->guest_code }})
                            </option>
                        @endforeach
                    </select>

                    @error('related_guest_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kinship_type_id" class="block text-sm font-medium text-gray-700">
                        Parentesco
                    </label>

                    <select name="kinship_type_id" id="kinship_type_id" required
                        class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">Selecciona un parentesco</option>

                        @foreach ($kinshipTypes as $kinshipType)
                            <option value="{{ $kinshipType->id }}"
                                @selected(old('kinship_type_id') == $kinshipType->id)>
                                {{ $kinshipType->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('kinship_type_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="rounded-md bg-refettorio px-4 py-2 text-white hover:underline cursor-pointer">
                    Registrar relación
                </button>
            </form>
        </div>
    </div>


    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">
                Historial de asistencias
            </h2>

            <form action="{{ route('guests.attendances.store', $guest) }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700 cursor-pointer"
                >
                    Registrar asistencia
                </button>
            </form>
        </div>

        @if ($guest->attendances->isEmpty())
            <p class="text-sm text-gray-500">
                No hay asistencias registradas.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Fecha</th>
                            <th class="px-4 py-3 font-semibold">Hora</th>
                            <th class="px-4 py-3 font-semibold">Registrado por</th>
                            <th class="px-4 py-3 font-semibold">Estado</th>
                            <th class="px-4 py-3 font-semibold">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($guest->attendances->sortByDesc('attended_at') as $attendance)
                            <tr>
                                <td class="px-4 py-3">
                                    {{ $attendance->attended_at->format('d/m/Y') }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $attendance->attended_at->format('H:i') }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $attendance->user->username ?? 'No disponible' }}
                                </td>

                                <td class="px-4 py-3">
                                    @if ($attendance->status === 'valid')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Válida
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                            Cancelada
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    @if ($attendance->status === 'valid')
                                        <div class="flex flex-col gap-2">

                                            <form
                                                action="{{ route('guests.attendances.update', [$guest, $attendance]) }}"
                                                method="POST"
                                                class="space-y-2"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <input
                                                    type="datetime-local"
                                                    name="attended_at"
                                                    value="{{ $attendance->attended_at->format('Y-m-d\TH:i') }}"
                                                    max="{{ now()->format('Y-m-d\TH:i') }}"
                                                    required
                                                    class="w-full rounded-md border-gray-300 text-xs"
                                                >

                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-700"
                                                >
                                                    Corregir
                                                </button>
                                            </form>

                                            <form
                                                action="{{ route('guests.attendances.cancel', [$guest, $attendance]) }}"
                                                method="POST"
                                                onsubmit="return confirm('¿Deseas cancelar esta asistencia?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700"
                                                >
                                                    Cancelar
                                                </button>
                                            </form>

                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400">Sin acciones</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if (session('success'))
            <p class="mt-3 text-sm text-green-600">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="mt-3 text-sm text-red-600">{{ session('error') }}</p>
        @endif
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Ciclos de asistencia
        </h2>

        @forelse ($guest->cycles->sortByDesc('cycle_number') as $cycle)
            @php
                $total = $cycle->attendances->where('status', 'valid')->count();
                $progress = min(($total / 90) * 100, 100);
            @endphp

            <div class="mb-5 rounded-lg border border-gray-200 p-4">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">
                        Ciclo {{ $cycle->cycle_number }}
                    </h3>

                    <span class="text-sm text-gray-600">
                        {{ $total }} / 90 asistencias
                    </span>
                </div>

                <div class="h-3 w-full rounded-full bg-gray-200">
                    <div
                        class="h-3 rounded-full bg-refettorio"
                        style="width: {{ $progress }}%"
                    ></div>
                </div>

                <p class="mt-3 text-sm text-gray-600">
                    @if ($cycle->status === 'active')
                        Estado: Activo
                    @elseif ($cycle->status === 'in_pause')
                        Estado: En pausa
                        @if ($cycle->pause_ends_at)
                            — Finaliza el {{ $cycle->pause_ends_at->format('d/m/Y') }}
                        @endif
                    @elseif ($cycle->status === 'pending')
                        Estado: Pendiente de reanudar
                    @else
                        Estado: {{ $cycle->status }}
                    @endif
                </p>
            </div>
        @empty
            <p class="text-sm text-gray-500">
                No hay ciclos de asistencia registrados.
            </p>
        @endforelse
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Historial de cambios
        </h2>

        @forelse ($guest->changeHistories as $history)
            <div class="mb-3 border-b border-gray-100 pb-3">
                <p class="font-medium text-gray-800">
                    {{ $history->field_name }}
                </p>

                <p class="text-sm text-gray-600">
                    {{ $history->old_value ?? 'Sin valor anterior' }}
                    →
                    {{ $history->new_value ?? 'Sin valor nuevo' }}
                </p>

                <p class="text-xs text-gray-400">
                    {{ $history->user->username ?? 'Usuario desconocido' }}
                    · {{ $history->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
        @empty
            <p class="text-sm text-gray-500">
                No hay cambios registrados.
            </p>
        @endforelse
    </div>

</div>
@endsection