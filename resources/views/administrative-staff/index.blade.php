@extends('layouts.app')

@section('title', 'Personal Administrativo | Refettorio')

@section('content')

    <div class="min-h-screen bg-gray-50">

        {{-- Encabezado --}}
        <header class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <img
                        src="{{ asset('images/refettorio_logo.png') }}"
                        alt="Refettorio"
                        class="h-12 w-auto"
                    >
                    <div>
                        <h1 class="text-lg font-semibold text-gray-800">
                            Refettorio
                        </h1>
                        <p class="text-sm text-gray-500">
                            Módulo de Personal Administrativo
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('dashboard') }}"
                    class="text-sm font-medium text-refettorio hover:text-refettorio-dark transition"
                >
                    Volver al panel
                </a>
            </div>
        </header>

        {{-- Contenido principal --}}
        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Personal Administrativo
                    </h2>
                    <p class="mt-2 text-gray-600">
                        Consulta, registra y actualiza los datos del personal administrativo del Refettorio.
                    </p>
                </div>

                <a
                    href="{{ route('personal.administrative-staff.create') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                >
                    Registrar personal
                </a>
            </div>

            {{-- Mensajes de estado --}}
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
                                    Nombre completo
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Contacto
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Tarea que desempeña
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($staff as $member)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                        {{ trim("{$member->first_names} {$member->paternal_surname} {$member->maternal_surname}") }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        <div>{{ $member->phone ?? 'Sin teléfono' }}</div>
                                        <div class="text-xs text-gray-400">{{ $member->email ?? 'Sin correo' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $member->task }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                        <a
                                            href="{{ route('personal.administrative-staff.edit', $member) }}"
                                            class="font-medium text-refettorio hover:text-refettorio-dark"
                                        >
                                            Editar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                                        No hay personal administrativo registrado todavía.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>

        {{-- Pie de página --}}
        <footer class="text-center py-6 text-sm text-gray-500">
            Refettorio Mérida · Sistema de gestión institucional
        </footer>

    </div>

@endsection