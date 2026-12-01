@extends('layouts.app')

@section('title', 'Reportar incidencia | Refettorio')

@section('content')
<div class="min-h-screen bg-gray-50">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/refettorio_logo.png') }}" alt="Refettorio" class="h-12 w-auto">
                <div>
                    <h1 class="text-lg font-semibold text-gray-800">Refettorio</h1>
                    <p class="text-sm text-gray-500">Convivencia e incidencias de invitados</p>
                </div>
            </div>

            <a href="{{ route('guests.show', $guest) }}" class="text-sm font-medium text-refettorio hover:text-refettorio-dark">
                Volver a la ficha
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Reportar incidencia de invitado</h2>
            <p class="mt-2 text-gray-600">
                Invitado:
                <span class="font-semibold text-gray-800">
                    {{ trim("{$guest->first_names} {$guest->paternal_surname} {$guest->maternal_surname}") }}
                </span>.
                La fecha y la hora del reporte se registran automáticamente al guardar.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('guests.incidents.store', $guest) }}"
              class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm space-y-6">
            @csrf

            <div>
                <label for="reason" class="mb-1.5 block text-sm font-medium text-gray-700">
                    Motivo del reporte o conducta observada <span class="text-red-600">*</span>
                </label>
                <textarea id="reason" name="reason" rows="5" required maxlength="2000"
                          placeholder="Describe brevemente lo ocurrido (agresión verbal, falta al reglamento o situación que afecte la sana convivencia)..."
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio">{{ old('reason') }}</textarea>
            </div>

            <div class="pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('guests.show', $guest) }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancelar
                </a>

                <button type="submit"
                        class="rounded-lg bg-refettorio px-6 py-2.5 text-sm font-semibold text-white hover:bg-refettorio-dark">
                    Guardar reporte
                </button>
            </div>
        </form>

    </main>
</div>
@endsection