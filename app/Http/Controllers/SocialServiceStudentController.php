<?php

namespace App\Http\Controllers;

use App\Models\SocialServiceStudent;
use Illuminate\Http\Request;

class SocialServiceStudentController extends Controller
{
    public function index()
    {
        $students = SocialServiceStudent::orderBy('end_date')
            ->orderBy('paternal_surname')
            ->orderBy('maternal_surname')
            ->orderBy('first_names')
            ->get();

        $inProgress = $students->filter(
            fn ($student) => $student->status === 'En curso'
        );

        $finished = $students->filter(
            fn ($student) => $student->status === 'Finalizado'
        );

        return view('social-service.index', compact('inProgress', 'finished'));
    }

    public function create()
    {
        return view('social-service.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paternal_surname' => 'required|string|max:100',
            'maternal_surname' => 'nullable|string|max:100',
            'first_names' => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'institution' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'task' => 'required|string|max:255',
        ]);

        SocialServiceStudent::create($validated);

        return redirect()
            ->route('personal.social-service.index')
            ->with('success', 'Estudiante de servicio social registrado correctamente.');
    }

    public function edit(SocialServiceStudent $socialServiceStudent)
    {
        return view('social-service.edit', compact('socialServiceStudent'));
    }

    public function update(Request $request, SocialServiceStudent $socialServiceStudent)
    {
        $validated = $request->validate([
            'paternal_surname' => 'required|string|max:100',
            'maternal_surname' => 'nullable|string|max:100',
            'first_names' => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'institution' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'task' => 'required|string|max:255',
        ]);

        $socialServiceStudent->update($validated);

        return redirect()
            ->route('personal.social-service.index')
            ->with('success', 'Datos del estudiante actualizados correctamente.');
    }
}