<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\VolunteerOrganization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VolunteerController extends Controller
{
    /**
     * Mostrar los registros del día actual.
     */
    public function index()
    {
        $today = today();

        $volunteers = Volunteer::with('registradoPor')
            ->whereDate('fecha', $today)
            ->orderBy('nombre')
            ->get();

        $organizations = VolunteerOrganization::with('registradoPor')
            ->whereDate('fecha', $today)
            ->orderBy('nombre_organizacion')
            ->get();

        $totalIndividuals = $volunteers->count();

        $individualsHere = $volunteers
            ->where('modalidad_comida', 'comer_aqui')
            ->count();

        $individualsTakeaway = $volunteers
            ->where('modalidad_comida', 'para_llevar')
            ->count();

        $totalGroup = $organizations->sum('total_voluntarios');
        $groupHere = $organizations->sum('comen_aqui');
        $groupTakeaway = $organizations->sum('para_llevar');

        $totalVolunteers = $totalIndividuals + $totalGroup;

        $totalHere = $individualsHere + $groupHere;
        $totalTakeaway = $individualsTakeaway + $groupTakeaway;

        return view('volunteers.index', compact(
            'volunteers',
            'organizations',
            'totalIndividuals',
            'totalGroup',
            'totalVolunteers',
            'totalHere',
            'totalTakeaway'
        ));
    }

    /**
     * Registrar varios voluntarios individuales.
     */
    public function storeIndividuals(Request $request)
    {
        $validated = $request->validate([
            'volunteers' => ['required', 'array', 'min:1'],
            'volunteers.*.nombre' => ['required', 'string', 'max:255'],
            'volunteers.*.modalidad_comida' => [
                'required',
                'in:comer_aqui,para_llevar',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['volunteers'] as $volunteerData) {
                Volunteer::create([
                    'nombre' => $volunteerData['nombre'],
                    'modalidad_comida' => $volunteerData['modalidad_comida'],
                    'fecha' => today(),
                    'registrado_por' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('volunteers.index')
            ->with('success', 'Los voluntarios individuales se registraron correctamente.');
    }

    /**
     * Registrar un grupo de voluntarios.
     */
    public function storeOrganization(Request $request)
    {
        $validated = $request->validate([
            'nombre_organizacion' => ['required', 'string', 'max:255'],
            'razon_social' => ['required', 'string', 'max:255'],
            'total_voluntarios' => ['required', 'integer', 'min:1'],
            'comen_aqui' => ['required', 'integer', 'min:0'],
            'para_llevar' => ['required', 'integer', 'min:0'],
        ]);

        if (
            (int) $validated['comen_aqui'] + (int) $validated['para_llevar']
            !== (int) $validated['total_voluntarios']
        ) {
            throw ValidationException::withMessages([
                'total_voluntarios' => 'La suma de las modalidades debe coincidir con el total de voluntarios.',
            ]);
        }

        VolunteerOrganization::create([
            'nombre_organizacion' => $validated['nombre_organizacion'],
            'razon_social' => $validated['razon_social'],
            'total_voluntarios' => $validated['total_voluntarios'],
            'comen_aqui' => $validated['comen_aqui'],
            'para_llevar' => $validated['para_llevar'],
            'fecha' => today(),
            'registrado_por' => auth()->id(),
        ]);

        return redirect()
            ->route('volunteers.index')
            ->with('success', 'El grupo de voluntarios se registró correctamente.');
    }

    /**
     * Consultar registros de días anteriores.
     */
    public function history(Request $request)
    {
        $validated = $request->validate([
            'fecha' => ['nullable', 'date', 'before:today'],
        ]);

        $queryDate = $validated['fecha'] ?? null;

        $volunteersQuery = Volunteer::with('registradoPor')
            ->whereDate('fecha', '<', today());

        $organizationsQuery = VolunteerOrganization::with('registradoPor')
            ->whereDate('fecha', '<', today());

        if ($queryDate) {
            $volunteersQuery->whereDate('fecha', $queryDate);
            $organizationsQuery->whereDate('fecha', $queryDate);
        }

        $volunteers = $volunteersQuery
            ->orderByDesc('fecha')
            ->orderBy('nombre')
            ->get();

        $organizations = $organizationsQuery
            ->orderByDesc('fecha')
            ->orderBy('nombre_organizacion')
            ->get();

        
        $dailyTotals = collect();

        foreach ($volunteers as $volunteer) {
            $date = $volunteer->fecha->format('Y-m-d');

            $totals = $dailyTotals->get($date, [
                'individuales' => 0,
                'grupales' => 0,
                'total' => 0,
                'comen_aqui' => 0,
                'para_llevar' => 0,
            ]);

            $totals['individuales']++;
            $totals['total']++;

            if ($volunteer->modalidad_comida === 'comer_aqui') {
                $totals['comen_aqui']++;
            } else {
                $totals['para_llevar']++;
            }

            $dailyTotals->put($date, $totals);
        }

        foreach ($organizations as $organization) {
            $date = $organization->fecha->format('Y-m-d');

            $totals = $dailyTotals->get($date, [
                'individuales' => 0,
                'grupales' => 0,
                'total' => 0,
                'comen_aqui' => 0,
                'para_llevar' => 0,
            ]);

            $totals['grupales'] += $organization->total_voluntarios;
            $totals['total'] += $organization->total_voluntarios;
            $totals['comen_aqui'] += $organization->comen_aqui;
            $totals['para_llevar'] += $organization->para_llevar;

            $dailyTotals->put($date, $totals);
        }

        $dailyTotals = $dailyTotals->sortKeysDesc();


        return view('volunteers.history', compact(
            'volunteers',
            'organizations',
            'queryDate',
            'dailyTotals',
        ));
    }
}
