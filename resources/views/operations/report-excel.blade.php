<table>
    <thead>
        <tr>
            <th><strong>Reporte Operativo</strong></th>
            <th>Refettorio Mérida</th>
        </tr>
        <tr>
            <th><strong>Periodo evaluado</strong></th>
            <th>{{ $label }}</th>
        </tr>
        <tr>
            <th><strong>Asistencias válidas</strong></th>
            <th>{{ $metrics['attendances_count'] }}</th>
        </tr>
        <tr>
            <th><strong>Registros nuevos de invitados</strong></th>
            <th>{{ $metrics['new_guests_count'] }}</th>
        </tr>
        <tr>
            <th><strong>Incidencias reportadas</strong></th>
            <th>{{ $metrics['incidents_count'] }}</th>
        </tr>
    </thead>
</table>

<table>
    <thead>
        <tr>
            <th><strong>Detalle temporal</strong></th>
            <th><strong>Asistencias</strong></th>
            <th><strong>Registros nuevos</strong></th>
            <th><strong>Incidencias</strong></th>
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

<table>
    <thead>
        <tr>
            <th><strong>Fecha y hora</strong></th>
            <th><strong>Invitado</strong></th>
            <th><strong>Motivo del reporte</strong></th>
            <th><strong>Reportado por</strong></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($incidentsInPeriod as $incident)
            <tr>
                <td>{{ $incident->reported_at?->format('Y-m-d H:i:s') }}</td>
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