@extends('layouts.app')

@section('title', 'Incidencias y métricas operativas | Refettorio')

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
                <a href="{{ route('operations.incidents.index') }}" class="text-sm font-medium text-refettorio hover:text-refettorio-dark">
                    Historial de incidencias
                </a>
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">
                    Panel principal
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10 space-y-8">

        {{-- Encabezado y selector de periodo --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Operación general de invitados</h2>
                <p class="mt-1 text-gray-600">
                    Periodo: <span class="font-semibold text-gray-800">{{ $label }}</span>
                </p>
            </div>

            <div class="inline-flex rounded-lg border border-gray-200 bg-white p-1 shadow-sm self-start">
                <a href="{{ route('operations.index', ['period' => 'day']) }}"
                   class="rounded-md px-4 py-2 text-sm font-medium transition {{ $period === 'day' ? 'bg-refettorio text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    Día
                </a>
                <a href="{{ route('operations.index', ['period' => 'week']) }}"
                   class="rounded-md px-4 py-2 text-sm font-medium transition {{ $period === 'week' ? 'bg-refettorio text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    Semana
                </a>
                <a href="{{ route('operations.index', ['period' => 'month']) }}"
                   class="rounded-md px-4 py-2 text-sm font-medium transition {{ $period === 'month' ? 'bg-refettorio text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    Mes
                </a>
            </div>
        </div>

        {{-- Descarga de reportes según periodo --}}
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white px-6 py-4 shadow-sm">
            <div class="text-sm text-gray-600">
                Exportar reporte de <span class="font-semibold text-gray-800">{{ $label }}</span>:
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('operations.metrics.export', ['period' => $period, 'format' => 'pdf']) }}"
                   class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Descargar PDF
                </a>
                <a href="{{ route('operations.metrics.export', ['period' => $period, 'format' => 'excel']) }}"
                   class="inline-flex items-center rounded-lg bg-refettorio px-4 py-2 text-sm font-semibold text-white hover:bg-refettorio-dark transition">
                    Descargar Excel
                </a>
            </div>
        </div>

        {{-- Métricas principales: Asistencias, Registros nuevos, Incidencias --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Asistencias</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">{{ $metrics['attendances_count'] }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $label }}</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Registros nuevos</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">{{ $metrics['new_guests_count'] }}</p>
                <p class="mt-1 text-xs text-gray-500">Invitados registrados en el periodo</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Incidencias</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">{{ $metrics['incidents_count'] }}</p>
                <p class="mt-1 text-xs text-gray-500">Reportes de conducta en el periodo</p>
            </div>
        </div>

        {{-- Gráfica operativa del periodo --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Comportamiento operativo ({{ $label }})</h3>
            <div class="relative h-80">
                <canvas id="operationsChart"></canvas>
            </div>
        </div>

        {{-- Incidencias del periodo --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Incidencias del periodo</h3>
                <a href="{{ route('operations.incidents.index') }}" class="text-sm font-medium text-refettorio hover:text-refettorio-dark">
                    Ver todo el historial
                </a>
            </div>

            @if ($incidentsInPeriod->isEmpty())
                <p class="text-sm text-gray-500">No se registraron incidencias en este periodo.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Fecha y hora</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Invitado</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Motivo</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Reportado por</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($incidentsInPeriod as $incident)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                        {{ $incident->reported_at?->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-800">
                                        {{ trim("{$incident->guest->first_names} {$incident->guest->paternal_surname} {$incident->guest->maternal_surname}") }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $incident->reason }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                                        {{ $incident->user->name ?? 'Usuario' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('operationsChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartSeries['labels']),
                datasets: [
                    {
                        label: 'Asistencias',
                        data: @json($chartSeries['attendances']),
                        borderColor: '#15803d',
                        backgroundColor: 'rgba(21, 128, 61, 0.15)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Registros nuevos',
                        data: @json($chartSeries['new_guests']),
                        borderColor: '#1d4ed8',
                        backgroundColor: 'rgba(29, 78, 216, 0.12)',
                        tension: 0.3,
                        fill: false
                    },
                    {
                        label: 'Incidencias',
                        data: @json($chartSeries['incidents']),
                        borderColor: '#b91c1c',
                        backgroundColor: 'rgba(185, 28, 28, 0.12)',
                        tension: 0.3,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }
</script>
@endsection