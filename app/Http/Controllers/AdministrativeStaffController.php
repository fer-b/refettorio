<?php

namespace App\Http\Controllers;

use App\Models\AdministrativeStaff;
use Illuminate\Http\Request;

class AdministrativeStaffController extends Controller
{
    public function index()
    {
        $staff = AdministrativeStaff::orderBy('paternal_surname')
            ->orderBy('maternal_surname')
            ->orderBy('first_names')
            ->get();

        return view('administrative-staff.index', compact('staff'));
    }

    public function create()
    {
        return view('administrative-staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paternal_surname' => 'required|string|max:100',
            'maternal_surname' => 'nullable|string|max:100',
            'first_names' => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'task' => 'required|string|max:255',
        ]);

        AdministrativeStaff::create($validated);

        return redirect()
            ->route('personal.administrative-staff.index')
            ->with('success', 'Personal administrativo registrado correctamente.');
    }

    public function edit(AdministrativeStaff $administrativeStaff)
    {
        return view('administrative-staff.edit', compact('administrativeStaff'));
    }

    public function update(Request $request, AdministrativeStaff $administrativeStaff)
    {
        $validated = $request->validate([
            'paternal_surname' => 'required|string|max:100',
            'maternal_surname' => 'nullable|string|max:100',
            'first_names' => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'task' => 'required|string|max:255',
        ]);

        $administrativeStaff->update($validated);

        return redirect()
            ->route('personal.administrative-staff.index')
            ->with('success', 'Datos del personal actualizados correctamente.');
    }
}