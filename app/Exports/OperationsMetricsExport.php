<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class OperationsMetricsExport implements FromView, ShouldAutoSize
{
    public function __construct(
        protected string $label,
        protected array $metrics,
        protected array $chartSeries,
        protected $incidentsInPeriod
    ) {}

    public function view(): View
    {
        return view('operations.report-excel', [
            'label'             => $this->label,
            'metrics'           => $this->metrics,
            'chartSeries'       => $this->chartSeries,
            'incidentsInPeriod' => $this->incidentsInPeriod,
        ]);
    }
}