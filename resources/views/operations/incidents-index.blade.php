@extends('layouts.app')

@section('title', 'Historial de incidencias | Refettorio')

@section('content')
<div class="min-h-screen bg-gray-50">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/refettorio_logo.png') }}" alt="Refettorio" class="h-12 w-auto">
                <div>
                    <h1 class="text-lg font-semibold text-gray-800">Refettorio</h1>
                    <p class="text-sm text-gray-500">Incidencias y métricas operativas</p>
                </div>
            </div>

            <div class="flex items-center gap-5">
                <a href="{{ route('operations.index') }}" class="text-sm font-medium text-refettorio hover:text-refettorio-dark">
                    Métricas operativas
                </a>
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">
                    Panel principal
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Historial de incidencias de invitados</h2>
                <p class="mt-2 text-gray-600">
                    Registro cronológico de reportes de conducta y convivencia levantados en el Refettorio.
                </p>
            </div>

            <a href="{{ route('guests.index') }}"
               class="inline-flex items-center justify-center rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition">
                Ir a invitados para reportar
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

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
                                    No hay incidencias registradas todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($incidents->hasPages())
            <div class="mt-6">
                {{ $incidents->links() }}
            </div>
        @endif

    </main>
</div>
@endsection