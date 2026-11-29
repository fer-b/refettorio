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
                            class="bg-red-600 rounded-lg border border-gray-300 px-5 py-2 text-sm font-semibold text-white hover:bg-red-800 mt-4">
                        {{ $guest->is_active ? 'Desactivar invitado' : 'Activar invitado' }}
                    </button>
                </form>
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
                — {{ $relationship->kinshipType->name }}
            </p>
        @empty
            <p class="text-sm text-gray-500">
                No hay relaciones familiares registradas.
            </p>
        @endforelse
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Historial de asistencias
        </h2>

        <p class="text-sm text-gray-500">
            {{ $guest->attendances->count() }} registros de asistencia.
        </p>
    </div>

    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Ciclos de asistencia
        </h2>

        <p class="text-sm text-gray-500">
            {{ $guest->cycles->count() }} ciclos registrados.
        </p>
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