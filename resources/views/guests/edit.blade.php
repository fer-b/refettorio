@extends('layouts.app')

@section('title', 'Editar invitado | Refettorio')

@section('content')
<div class="mx-auto max-w-5xl px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('guests.show', $guest) }}"
           class="text-sm font-medium text-refettorio hover:underline">
            ← Volver al perfil
        </a>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Editar ficha</h1>
        <p class="mt-1 text-sm text-gray-600">
            {{ $guest->guest_code }} — {{ $guest->first_names }}
            {{ $guest->paternal_surname }}
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
            <ul class="list-inside list-disc text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('guests.update', $guest) }}"
          class="rounded-xl border border-gray-200 bg-white p-6">
        @csrf
        @method('PUT')

        <h2 class="mb-5 text-lg font-semibold text-gray-800">Datos personales</h2>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <label for="paternal_surname" class="mb-1 block text-sm font-medium text-gray-700">
                    Apellido paterno *
                </label>
                <input id="paternal_surname" name="paternal_surname" type="text"
                       value="{{ old('paternal_surname', $guest->paternal_surname) }}"
                       required maxlength="100"
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="maternal_surname" class="mb-1 block text-sm font-medium text-gray-700">
                    Apellido materno
                </label>
                <input id="maternal_surname" name="maternal_surname" type="text"
                       value="{{ old('maternal_surname', $guest->maternal_surname) }}"
                       maxlength="100"
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="first_names" class="mb-1 block text-sm font-medium text-gray-700">
                    Nombre(s) *
                </label>
                <input id="first_names" name="first_names" type="text"
                       value="{{ old('first_names', $guest->first_names) }}"
                       required maxlength="150"
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="birth_date" class="mb-1 block text-sm font-medium text-gray-700">
                    Fecha de nacimiento
                </label>
                <input id="birth_date" name="birth_date" type="date"
                       value="{{ old('birth_date', $guest->birth_date?->format('Y-m-d')) }}"
                       max="{{ today()->format('Y-m-d') }}"
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="sex" class="mb-1 block text-sm font-medium text-gray-700">
                    Sexo
                </label>
                <select id="sex" name="sex" class="w-full rounded-lg border-gray-300">
                    <option value="">Sin especificar</option>
                    <option value="Masculino" @selected(old('sex', $guest->sex) === 'Masculino')>Masculino</option>
                    <option value="Femenino" @selected(old('sex', $guest->sex) === 'Femenino')>Femenino</option>
                </select>
            </div>

            <div>
                <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">
                    Teléfono
                </label>
                <input id="phone" name="phone" type="text"
                       value="{{ old('phone', $guest->phone) }}"
                       maxlength="10"
                       class="w-full rounded-lg border-gray-300"
                       placeholder="Ejemplo: 9993237865">
            </div>

            <div class="md:col-span-2">
                <label for="address" class="mb-1 block text-sm font-medium text-gray-700">
                    Domicilio
                </label>
                <textarea id="address" name="address" rows="2"
                          class="w-full rounded-lg border-gray-300">{{ old('address', $guest->address) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label for="observations" class="mb-1 block text-sm font-medium text-gray-700">
                    Observaciones
                </label>
                <textarea id="observations" name="observations" rows="3"
                          class="w-full rounded-lg border-gray-300">{{ old('observations', $guest->observations) }}</textarea>
            </div>

        </div>

        <hr class="my-8">

        <h2 class="mb-5 text-lg font-semibold text-gray-800">
            Contacto de emergencia
        </h2>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <label for="emergency_contact_name" class="mb-1 block text-sm font-medium text-gray-700">
                    Nombre del contacto
                </label>
                <input id="emergency_contact_name" name="emergency_contact_name" type="text"
                       value="{{ old('emergency_contact_name', $guest->emergency_contact_name) }}"
                       maxlength="150"
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="emergency_contact_phone" class="mb-1 block text-sm font-medium text-gray-700">
                    Teléfono del contacto
                </label>
                <input id="emergency_contact_phone" name="emergency_contact_phone" type="text"
                       value="{{ old('emergency_contact_phone', $guest->emergency_contact_phone) }}"
                       maxlength="10"
                       class="w-full rounded-lg border-gray-300"
                       placeholder="Ejemplo: 9993237865">
            </div>

        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit"
                    class="rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark">
                Guardar cambios
            </button>

            <a href="{{ route('guests.show', $guest) }}"
               class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancelar
            </a>
        </div>

    </form>
</div>
@endsection