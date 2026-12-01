<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestAttendance;
use App\Models\GuestIncident;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Exports\OperationsMetricsExport;
use Maatwebsite\Excel\Facades\Excel;

class OperationController extends Controller
{
    public function index(Request $request)
    {
        $period = $this->resolvePeriod($request->query('period'));
        [$start, $end, $label] = $this->dateRangeForPeriod($period);

        $data = $this->gatherMetricsData($period, $start, $end);

        return view('operations.index', array_merge([
            'period' => $period,
            'label'  => $label,
            'start'  => $start,
            'end'    => $end,
        ], $data));
    }

    public function exportMetrics(Request $request)
    {
        $period = $this->resolvePeriod($request->query('period'));
        $format = in_array($request->query('format'), ['pdf', 'excel'], true)
            ? $request->query('format')
            : 'excel';

        [$start, $end, $label] = $this->dateRangeForPeriod($period);
        $data = $this->gatherMetricsData($period, $start, $end);

        if ($format === 'pdf') {
            $payload = array_merge([
                'period' => $period,
                'label'  => $label,
                'start'  => $start,
                'end'    => $end,
            ], $data);

            if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                return \Barryvdh\DomPDF\Facade\Pdf::loadView('operations.report-pdf', $payload)
                    ->download("metricas-operativas-{$period}-" . now()->format('Ymd') . '.pdf');
            }

            return view('operations.report-pdf', $payload);
        }

        $fileName = "metricas-operativas-{$period}-" . now()->format('Ymd') . '.xlsx';

        return Excel::download(
            new OperationsMetricsExport(
                $label,
                $data['metrics'],
                $data['chartSeries'],
                $data['incidentsInPeriod']
            ),
            $fileName
        );
    }

    private function gatherMetricsData(string $period, Carbon $start, Carbon $end): array
    {
        // 1. Asistencias válidas (excluyendo canceladas)
        $attendancesCollection = GuestAttendance::whereBetween('attended_at', [$start, $end])
            ->whereNull('cancelled_at')
            ->get();

        // 2. Nuevos invitados dados de alta en el sistema
        $newGuestsCollection = Guest::whereBetween('created_at', [$start, $end])
            ->get();

        // 3. Incidencias registradas
        $incidentsInPeriod = GuestIncident::with(['guest', 'user'])
            ->whereBetween('reported_at', [$start, $end])
            ->latest('reported_at')
            ->get();

        $labels          = [];
        $attendancesData = [];
        $newGuestsData   = [];
        $incidentsData   = [];

        if ($period === 'day') {
            // Desglose por horas del comedor (00:00 a 23:00)
            for ($hour = 0; $hour < 24; $hour++) {
                $labels[] = sprintf('%02d:00', $hour);

                $attendancesData[] = $attendancesCollection->filter(
                    fn ($item) => optional($item->attended_at)->hour === $hour
                )->count();

                $newGuestsData[] = $newGuestsCollection->filter(
                    fn ($item) => optional($item->created_at)->hour === $hour
                )->count();

                $incidentsData[] = $incidentsInPeriod->filter(
                    fn ($item) => optional($item->reported_at)->hour === $hour
                )->count();
            }
        } else {
            // Desglose día por día para semana o mes
            foreach (CarbonPeriod::create($start->copy()->startOfDay(), '1 day', $end->copy()->endOfDay()) as $date) {
                $dayKey   = $date->format('Y-m-d');
                $labels[] = $date->format('d/m');

                $attendancesData[] = $attendancesCollection->filter(
                    fn ($item) => optional($item->attended_at)->format('Y-m-d') === $dayKey
                )->count();

                $newGuestsData[] = $newGuestsCollection->filter(
                    fn ($item) => optional($item->created_at)->format('Y-m-d') === $dayKey
                )->count();

                $incidentsData[] = $incidentsInPeriod->filter(
                    fn ($item) => optional($item->reported_at)->format('Y-m-d') === $dayKey
                )->count();
            }
        }

        return [
            'metrics' => [
                'attendances_count' => $attendancesCollection->count(),
                'new_guests_count'  => $newGuestsCollection->count(),
                'incidents_count'   => $incidentsInPeriod->count(),
            ],
            'incidentsInPeriod' => $incidentsInPeriod,
            'chartSeries' => [
                'labels'      => $labels,
                'attendances' => $attendancesData,
                'new_guests'  => $newGuestsData,
                'incidents'   => $incidentsData,
            ],
        ];
    }

    private function resolvePeriod(?string $period): string
    {
        return in_array($period, ['day', 'week', 'month'], true) ? $period : 'day';
    }

    private function dateRangeForPeriod(string $period): array
    {
        $now = Carbon::now();

        return match ($period) {
            'week' => [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek(),
                'Esta semana (' . $now->copy()->startOfWeek()->format('d/m/Y') . ' - ' . $now->copy()->endOfWeek()->format('d/m/Y') . ')',
            ],
            'month' => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
                'Este mes (' . $now->copy()->translatedFormat('F Y') . ')',
            ],
            default => [
                $now->copy()->startOfDay(),
                $now->copy()->endOfDay(),
                'Hoy (' . $now->copy()->format('d/m/Y') . ')',
            ],
        };
    }
}