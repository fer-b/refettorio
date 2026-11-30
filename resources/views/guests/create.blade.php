
@extends('layouts.app')

@section('title', 'Nuevo invitado | Refettorio')

@section('content')
<div class="min-h-screen bg-gray-50">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/refettorio_logo.png') }}" alt="Refettorio" class="h-12 w-auto">
                <div>
                    <h1 class="text-lg font-semibold text-gray-800">Refettorio</h1>
                    <p class="text-sm text-gray-500">Gestión de invitados</p>
                </div>
            </div>

            <a href="{{ route('guests.index') }}" class="text-sm font-medium text-refettorio hover:text-refettorio-dark">
                Volver al padrón
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Registrar nuevo invitado</h2>
            <p class="mt-2 text-gray-600">Completa los datos de la ficha. El ID interno se asignará automáticamente.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('guests.store') }}"
              class="rounded-xl border border-gray-200 bg-white p-6">
            @csrf

            <h3 class="mb-5 text-lg font-semibold text-gray-800">Datos personales</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="paternal_surname" class="mb-1 block text-sm font-medium text-gray-700">
                        Apellido paterno *
                    </label>
                    <input id="paternal_surname" name="paternal_surname" type="text"
                           value="{{ old('paternal_surname') }}" required maxlength="100"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label for="maternal_surname" class="mb-1 block text-sm font-medium text-gray-700">
                        Apellido materno
                    </label>
                    <input id="maternal_surname" name="maternal_surname" type="text"
                           value="{{ old('maternal_surname') }}" maxlength="100"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label for="first_names" class="mb-1 block text-sm font-medium text-gray-700">
                        Nombre(s) *
                    </label>
                    <input id="first_names" name="first_names" type="text"
                           value="{{ old('first_names') }}" required maxlength="150"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label for="birth_date" class="mb-1 block text-sm font-medium text-gray-700">
                        Fecha de nacimiento
                    </label>
                    <input id="birth_date" name="birth_date" type="date"
                           value="{{ old('birth_date') }}"
                           max="{{ today()->format('Y-m-d') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label for="sex" class="mb-1 block text-sm font-medium text-gray-700">
                        Sexo
                    </label>
                    <select id="sex" name="sex"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                        <option value="">Sin especificar</option>
                        <option value="Masculino" @selected(old('sex') === 'Masculino')>Masculino</option>
                        <option value="Femenino" @selected(old('sex') === 'Femenino')>Femenino</option>
                    </select>
                </div>

                <div>
                    <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">
                        Teléfono
                    </label>
                    <input id="phone" name="phone" type="text"
                           value="{{ old('phone') }}" maxlength="10"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                           placeholder="Ejemplo: 9993237865">
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="mb-1 block text-sm font-medium text-gray-700">
                        Domicilio
                    </label>
                    <textarea id="address" name="address" rows="2"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('address') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="observations" class="mb-1 block text-sm font-medium text-gray-700">
                        Observaciones
                    </label>
                    <textarea id="observations" name="observations" rows="3"
                              class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">{{ old('observations') }}</textarea>
                </div>

            </div>

            <hr class="my-8 border-gray-200">

            <h3 class="mb-5 text-lg font-semibold text-gray-800">Contacto de emergencia (opcional)</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="emergency_contact_name" class="mb-1 block text-sm font-medium text-gray-700">
                        Nombre del contacto
                    </label>
                    <input id="emergency_contact_name" name="emergency_contact_name" type="text"
                           value="{{ old('emergency_contact_name') }}" maxlength="150"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                </div>

                <div>
                    <label for="emergency_contact_phone" class="mb-1 block text-sm font-medium text-gray-700">
                        Teléfono del contacto
                    </label>
                    <input id="emergency_contact_phone" name="emergency_contact_phone" type="text"
                           value="{{ old('emergency_contact_phone') }}" maxlength="10"
                           class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                           placeholder="Ejemplo: 9993237865">
                </div>

            </div>

            <div class="mt-8 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('guests.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Cancelar
                </a>

                <button type="submit"
                        class="rounded-lg bg-refettorio px-6 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark">
                    Continuar
                </button>
            </div>

        </form>
    </main>
</div>
@endsection
