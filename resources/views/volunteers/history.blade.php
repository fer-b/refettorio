
@extends('layouts.app')

@section('title', 'Historial de voluntarios - Refettorio')

@section('content')
<div class="min-h-screen bg-gray-50 px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        {{-- Encabezado --}}
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Historial de voluntarios
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Consulta los registros de días anteriores.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('volunteers.index') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    Registro del día
                </a>

                <a href="{{ route('dashboard') }}"
                   class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Volver al panel
                </a>
            </div>
        </div>

        {{-- Filtro por fecha --}}
        <section class="mb-8 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">
                Buscar por fecha
            </h2>

            <form action="{{ route('volunteers.history') }}"
                  method="GET"
                  class="flex flex-col items-end gap-4 sm:flex-row">

                <div class="w-full sm:max-w-xs">
                    <label for="fecha" class="mb-1 block text-sm font-medium text-gray-700">
                        Fecha
                    </label>

                    <input
                        type="date"
                        id="fecha"
                        name="fecha"
                        value="{{ $queryDate }}"
                        max="{{ today()->subDay()->format('Y-m-d') }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                    >
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 sm:w-auto">
                    Buscar
                </button>

                @if ($queryDate)
                    <a href="{{ route('volunteers.history') }}"
                       class="w-full rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50 sm:w-auto">
                        Limpiar filtro
                    </a>
                @endif
            </form>
        </section>

        {{-- Resumen por día --}}
        <section class="mb-8">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">
                Resumen por día
            </h2>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @if ($dailyTotals->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Fecha</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Individuales</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Grupales</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Total</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Comer aquí</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Para llevar</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @foreach ($dailyTotals as $date => $totals)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-700">
                                            {{ $totals['individuales'] }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-700">
                                            {{ $totals['grupales'] }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm font-semibold text-gray-900">
                                            {{ $totals['total'] }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-700">
                                            {{ $totals['comen_aqui'] }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-700">
                                            {{ $totals['para_llevar'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="p-6 text-sm text-gray-500">
                        No hay registros históricos para mostrar.
                    </p>
                @endif
            </div>
        </section>

        {{-- Registros individuales --}}
        <section class="mb-8">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">
                Voluntarios individuales
            </h2>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @if ($volunteers->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Fecha</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Nombre</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Modalidad</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Registrado por</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @foreach ($volunteers as $volunteer)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                            {{ $volunteer->fecha->format('d/m/Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ $volunteer->nombre }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $volunteer->modalidad_comida === 'comer_aqui' ? 'Comer aquí' : 'Para llevar' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $volunteer->registradoPor->name }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="p-6 text-sm text-gray-500">
                        No hay voluntarios individuales en el periodo seleccionado.
                    </p>
                @endif
            </div>
        </section>

        {{-- Registros grupales --}}
        <section>
            <h2 class="mb-4 text-lg font-semibold text-gray-900">
                Organizaciones y empresas
            </h2>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @if ($organizations->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Fecha</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Organización</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Razón social</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Total</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Comer aquí</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-600">Para llevar</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Registrado por</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @foreach ($organizations as $organization)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                            {{ $organization->fecha->format('d/m/Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ $organization->nombre_organizacion }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $organization->razon_social }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm font-semibold text-gray-900">
                                            {{ $organization->total_voluntarios }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-700">
                                            {{ $organization->comen_aqui }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm text-gray-700">
                                            {{ $organization->para_llevar }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $organization->registradoPor->name }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="p-6 text-sm text-gray-500">
                        No hay organizaciones registradas en el periodo seleccionado.
                    </p>
                @endif
            </div>
        </section>

    </div>
</div>
@endsection
