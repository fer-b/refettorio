@extends('layouts.app')

@section('title', 'Incidencias de invitados | Refettorio')

@section('content')
<div class="min-h-screen bg-gray-50">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/refettorio_logo.png') }}" alt="Refettorio" class="h-12 w-auto">
                <div>
                    <h1 class="text-lg font-semibold text-gray-800">Refettorio</h1>
                    <p class="text-sm text-gray-500">Control de incidencias de invitados</p>
                </div>
            </div>

            <div class="flex items-center gap-5">
                <a href="{{ route('operations.index') }}" class="text-sm font-medium text-refettorio hover:text-refettorio-dark">
                    Métricas operativas
                </a>
                <a href="{{ route('guests.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">
                    Invitados
                </a>
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">
                    Panel principal
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10 space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Incidencias de invitados</h2>
                <p class="mt-1 text-gray-600">
                    Historial de reportes de conducta y convivencia ({{ $totalFiltered }} {{ $totalFiltered === 1 ? 'registro' : 'registros' }}).
                </p>
            </div>

            <a href="{{ route('guests.index') }}"
               class="inline-flex items-center justify-center rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition">
                Levantar reporte desde invitados
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filtros de búsqueda --}}
        <form method="GET" action="{{ route('operations.incidents.index') }}"
              class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label for="search" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">
                    Buscar invitado, motivo o usuario
                </label>
                <input type="text" id="search" name="search" value="{{ $search }}"
                       placeholder="Nombre, apellido o motivo..."
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio">
            </div>

            <div>
                <label for="date_from" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">
                    Fecha inicio
                </label>
                <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}"
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio">
            </div>

            <div>
                <label for="date_to" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-gray-500">
                    Fecha fin
                </label>
                <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}"
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="rounded-lg bg-refettorio px-4 py-2 text-sm font-semibold text-white hover:bg-refettorio-dark transition">
                    Filtrar
                </button>
                <a href="{{ route('operations.incidents.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Limpiar
                </a>
            </div>
        </form>

        {{-- Listado general de reportes --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Fecha y hora
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Invitado
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Motivo del reporte
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Reportado por
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($incidents as $incident)
                            <tr class="hover:bg-gray-50 align-top">
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                    <div class="font-medium text-gray-800">
                                        {{ $incident->reported_at?->format('d/m/Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $incident->reported_at?->format('H:i:s') }} hrs
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    <a href="{{ route('guests.show', $incident->guest) }}"
                                       class="font-medium text-refettorio hover:text-refettorio-dark">
                                        {{ trim("{$incident->guest->first_names} {$incident->guest->paternal_surname} {$incident->guest->maternal_surname}") }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 max-w-xl">
                                    {{ $incident->reason }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $incident->user->name ?? 'Usuario' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                                    No se encontraron incidencias con los criterios seleccionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($incidents->hasPages())
            <div>
                {{ $incidents->links() }}
            </div>
        @endif

    </main>
</div>
@endsection