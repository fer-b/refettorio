
@extends('layouts.app')

@section('title', 'Voluntarios | Refettorio')

@section('content')

<div class="min-h-screen bg-gray-50">

    {{-- Encabezado --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div class="flex items-center gap-4">
                <img
                    src="{{ asset('images/refettorio_logo.png') }}"
                    alt="Refettorio"
                    class="h-12 w-auto"
                >

                <div>
                    <h1 class="text-lg font-semibold text-gray-800">
                        Refettorio
                    </h1>
                    <p class="text-sm text-gray-500">
                        Gestión de voluntarios
                    </p>
                </div>
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="text-sm font-medium text-refettorio hover:text-refettorio-dark transition"
            >
                Volver al panel
            </a>

        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10">

        {{-- Título y navegación --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Registro de voluntarios
                </h2>

                <p class="mt-2 text-gray-600">
                    Captura y consulta de voluntarios del Refettorio.
                </p>
            </div>

            <a
                href="{{ route('volunteers.history') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
            >
                Consultar historial
            </a>

        </div>

        {{-- Fecha --}}
        <div class="mb-6 text-sm text-gray-600">
            Fecha de registro:
            <span class="font-semibold text-gray-800">
                {{ today()->format('d/m/Y') }}
            </span>
        </div>

        {{-- Mensajes --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Resumen del día --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-10">

            <div class="rounded-xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Total de voluntarios</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $totalVolunteers }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Voluntarios individuales</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $totalIndividuals }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Voluntarios de organizaciones</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $totalGroup }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Comida para aquí / para llevar</p>
                <p class="mt-2 text-lg font-bold text-gray-800">
                    {{ $totalHere }} / {{ $totalTakeaway }}
                </p>
            </div>

        </section>

        {{-- Registro individual --}}
        <section class="mb-10 rounded-xl border border-gray-200 bg-white p-6">

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Registro de voluntarios individuales
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Registra uno o varios voluntarios por cuenta propia.
                </p>
            </div>

            <form method="POST" action="{{ route('volunteers.individuals.store') }}">
                @csrf

                <div id="volunteer-rows">

                    <div class="volunteer-row grid grid-cols-1 md:grid-cols-12 gap-3 mb-3">

                        <div class="md:col-span-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nombre del voluntario
                            </label>

                            <input
                                type="text"
                                name="volunteers[0][nombre]"
                                required
                                maxlength="255"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                                placeholder="Nombre completo"
                            >
                        </div>

                        <div class="md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Modalidad de comida
                            </label>

                            <select
                                name="volunteers[0][modalidad_comida]"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                            >
                                <option value="">Seleccionar modalidad</option>
                                <option value="comer_aqui">Comer aquí</option>
                                <option value="para_llevar">Para llevar</option>
                            </select>
                        </div>

                        <div class="md:col-span-2 flex items-end">
                            <button
                                type="button"
                                class="remove-volunteer w-full rounded-lg border border-red-200 px-3 py-3 text-sm font-medium text-red-600 hover:bg-red-50 transition"
                                disabled
                            >
                                Quitar
                            </button>
                        </div>

                    </div>

                </div>

                <template id="volunteer-template">
                    <div class="volunteer-row grid grid-cols-1 md:grid-cols-12 gap-3 mb-3">

                        <div class="md:col-span-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nombre del voluntario
                            </label>

                            <input
                                type="text"
                                name="volunteers[__INDEX__][nombre]"
                                required
                                maxlength="255"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                                placeholder="Nombre completo"
                            >
                        </div>

                        <div class="md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Modalidad de comida
                            </label>

                            <select
                                name="volunteers[__INDEX__][modalidad_comida]"
                                required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                            >
                                <option value="">Seleccionar modalidad</option>
                                <option value="comer_aqui">Comer aquí</option>
                                <option value="para_llevar">Para llevar</option>
                            </select>
                        </div>

                        <div class="md:col-span-2 flex items-end">
                            <button
                                type="button"
                                class="remove-volunteer w-full rounded-lg border border-red-200 px-3 py-3 text-sm font-medium text-red-600 hover:bg-red-50 transition"
                            >
                                Quitar
                            </button>
                        </div>

                    </div>
                </template>

                <div class="flex flex-col sm:flex-row gap-3 mt-5">

                    <button
                        type="button"
                        id="add-volunteer"
                        class="rounded-lg border border-refettorio px-5 py-3 text-sm font-semibold text-refettorio hover:bg-gray-50 transition"
                    >
                        + Agregar otro voluntario
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                    >
                        Guardar voluntarios
                    </button>

                </div>

            </form>

        </section>

        {{-- Registro grupal --}}
        <section class="mb-10 rounded-xl border border-gray-200 bg-white p-6">

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Registro de organizaciones o empresas
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Registra un grupo completo sin capturar los nombres individuales de sus integrantes.
                </p>
            </div>

            <form method="POST" action="{{ route('volunteers.organizations.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nombre de la organización o empresa
                        </label>

                        <input
                            type="text"
                            name="nombre_organizacion"
                            value="{{ old('nombre_organizacion') }}"
                            required
                            maxlength="255"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                            placeholder="Ej. OXXO"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Razón social
                        </label>

                        <input
                            type="text"
                            name="razon_social"
                            value="{{ old('razon_social') }}"
                            required
                            maxlength="255"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                            placeholder="Razón social de la empresa"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Total de voluntarios
                        </label>

                        <input
                            type="number"
                            name="total_voluntarios"
                            value="{{ old('total_voluntarios') }}"
                            min="1"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Cantidad que come aquí
                        </label>

                        <input
                            type="number"
                            name="comen_aqui"
                            value="{{ old('comen_aqui', 0) }}"
                            min="0"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Cantidad para llevar
                        </label>

                        <input
                            type="number"
                            name="para_llevar"
                            value="{{ old('para_llevar', 0) }}"
                            min="0"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                    </div>

                </div>

                <div class="mt-6">
                    <button
                        type="submit"
                        class="rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                    >
                        Guardar organización
                    </button>
                </div>

            </form>

        </section>

        {{-- Registros individuales del día --}}
        <section class="mb-10">

            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Voluntarios individuales registrados hoy
            </h3>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Nombre
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Modalidad
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Registrado por
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($volunteers as $volunteer)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                        {{ $volunteer->nombre }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $volunteer->modalidad_comida === 'comer_aqui' ? 'Comer aquí' : 'Para llevar' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $volunteer->registradoPor->name }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No hay voluntarios individuales registrados hoy.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </section>

        {{-- Organizaciones del día --}}
        <section>

            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Organizaciones registradas hoy
            </h3>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Organización
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Razón social
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Total
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Comer aquí
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Para llevar
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Registrado por
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($organizations as $organization)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                        {{ $organization->nombre_organizacion }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $organization->razon_social }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $organization->total_voluntarios }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $organization->comen_aqui }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $organization->para_llevar }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $organization->registradoPor->name }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                                        No hay organizaciones registradas hoy.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </section>

    </main>

    <footer class="text-center py-6 text-sm text-gray-500">
        Refettorio Mérida · Sistema de gestión institucional
    </footer>

</div>

{{-- Agregar y quitar filas de voluntarios individuales --}}
<script>
    let volunteerIndex = 1;

    document.getElementById('add-volunteer').addEventListener('click', function () {
        const template = document.getElementById('volunteer-template').innerHTML;
        const newRow = template.replaceAll('__INDEX__', volunteerIndex);

        document.getElementById('volunteer-rows').insertAdjacentHTML('beforeend', newRow);

        volunteerIndex++;
    });

    document.getElementById('volunteer-rows').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-volunteer')) {
            const rows = document.querySelectorAll('.volunteer-row');

            if (rows.length > 1) {
                event.target.closest('.volunteer-row').remove();
            }
        }
    });
</script>

@endsection
