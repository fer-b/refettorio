<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestIncident;
use Illuminate\Http\Request;

class GuestIncidentController extends Controller
{
    public function index(Request $request)
    {
        $search   = trim((string)$request->query('search', ''));
        $dateFrom =$request->query('date_from');
        $dateTo   =$request->query('date_to');

        $query = GuestIncident::with(['guest', 'user'])
            ->latest('reported_at');

        if ($search !== '') {$query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "\%{$search}%")
                    ->orWhereHas('guest', function ($guestQuery) use ($search) {
                        $guestQuery->where('first_names', 'like', "\%{$search}%")
                            ->orWhere('paternal_surname', 'like', "%{$search}%")
                            ->orWhere('maternal_surname', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "\%{$search}%");
                    });
            });
        }

        if ($dateFrom) {
            $query->whereDate('reported_at', '>=',$dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('reported_at', '<=',$dateTo);
        }

        $incidents =$query->paginate(20)->withQueryString();
        $totalFiltered =$incidents->total();

        // Apunta directo a resources/views/guests/incidents/index.blade.php
        return view('guests.incidents.index', compact(
            'incidents',
            'search',
            'dateFrom',
            'dateTo',
            'totalFiltered'
        ));
    }

    public function create(Guest $guest)
    {
        return view('guests.incidents.create', compact('guest'));
    }

    public function store(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:2000'],
        ], [
            'reason.required' => 'Debes explicar el motivo del reporte.',
        ]);

        GuestIncident::create([
            'guest_id' => $guest->id,
            'user_id' => $request->user()->id,
            'reason' => $validated['reason'],
            'reported_at' => now(),
        ]);

        return redirect()
            ->route('guests.show', $guest)
            ->with('success', 'Reporte de incidencia registrado correctamente.');
    }
}