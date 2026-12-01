<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Operativo - Refettorio Mérida</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 24px;
        }
        h1 {
            font-size: 18px;
            margin: 0 0 4px 0;
            color: #111827;
        }
        h2 {
            font-size: 13px;
            margin: 20px 0 8px 0;
            color: #374151;
            text-transform: uppercase;
        }
        .meta {
            color: #6b7280;
            font-size: 11px;
            margin-bottom: 16px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary-table th,
        .summary-table td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            text-align: left;
        }
        .summary-table th {
            background-color: #f9fafb;
            font-size: 11px;
            color: #4b5563;
        }
        .summary-num {
            font-size: 15px;
            font-weight: bold;
            color: #111827;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            text-align: left;
            font-size: 11px;
        }
        .data-table th {
            background-color: #f3f4f6;
            text-transform: uppercase;
            font-size: 10px;
        }
        .no-print {
            margin-bottom: 14px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Imprimir / Guardar como PDF</button>
    </div>

    <h1>Refettorio Mérida — Métricas e Incidencias Operativas</h1>
    <div class="meta">
        Periodo: <strong>{{ $label }}</strong> · Generado: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table class="summary-table">
        <thead>
            <tr>
                <th>Asistencias válidas</th>
                <th>Registros nuevos de invitados</th>
                <th>Incidencias reportadas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="summary-num">{{ $metrics['attendances_count'] }}</td>
                <td class="summary-num">{{ $metrics['new_guests_count'] }}</td>
                <td class="summary-num">{{ $metrics['incidents_count'] }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Desglose por tramo del periodo</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tramo</th>
                <th>Asistencias</th>
                <th>Registros nuevos</th>
                <th>Incidencias</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($chartSeries['labels'] as $idx => $chartLabel)
                <tr>
                    <td>{{ $chartLabel }}</td>
                    <td>{{ $chartSeries['attendances'][$idx] ?? 0 }}</td>
                    <td>{{ $chartSeries['new_guests'][$idx] ?? 0 }}</td>
                    <td>{{ $chartSeries['incidents'][$idx] ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Incidencias registradas en el periodo</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th>Invitado</th>
                <th>Motivo</th>
                <th>Reportado por</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($incidentsInPeriod as $incident)
                <tr>
                    <td>{{ $incident->reported_at?->format('d/m/Y H:i:s') }}</td>
                    <td>{{ trim("{$incident->guest->first_names} {$incident->guest->paternal_surname} {$incident->guest->maternal_surname}") }}</td>
                    <td>{{ $incident->reason }}</td>
                    <td>{{ $incident->user->name ?? 'Usuario' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No se registraron incidencias en este periodo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>