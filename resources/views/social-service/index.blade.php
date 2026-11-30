@extends('layouts.app')

@section('title', 'Servicio Social | Refettorio')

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
                            Módulo de Servicio Social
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
                        Estudiantes de Servicio Social
                    </h2>
                    <p class="mt-2 text-gray-600">
                        Administra a los prestadores de servicio social en curso y consulta el historial de los que ya concluyeron.
                    </p>
                </div>

                <a
                    href="{{ route('personal.social-service.create') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                >
                    Registrar estudiante
                </a>
            </div>

            {{-- Mensajes de estado --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- 1. SECCIÓN: EN CURSO --}}
            <div class="mb-12">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-3 h-3 rounded-full bg-emerald-500"></span>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Servicio social en curso
                        </h3>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                        {{ $inProgress->count() }} {{ $inProgress->count() === 1 ? 'estudiante activo' : 'estudiantes activos' }}
                    </span>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Estudiante
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Institución / Escuela
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Contacto
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Tarea en Refettorio
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Periodo
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Estado
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($inProgress as $student)
                                    <tr class="hover:bg-gray-50">
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                            {{ trim("{$student->first_names} {$student->paternal_surname} {$student->maternal_surname}") }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                            {{ $student->institution }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                            <div>{{ $student->phone ?? 'Sin teléfono' }}</div>
                                            <div class="text-xs text-gray-400">{{ $student->email ?? 'Sin correo' }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                            {{ $student->task }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                            {{ $student->start_date?->format('d/m/Y') }} — {{ $student->end_date?->format('d/m/Y') }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm">
                                            <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                                                En curso
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                            <a
                                                href="{{ route('personal.social-service.edit', $student) }}"
                                                class="font-medium text-refettorio hover:text-refettorio-dark"
                                            >
                                                Editar
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                            No hay estudiantes con servicio social en curso actualmente.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 2. SECCIÓN: FICHA DE FINALIZADOS (HASTA ABAJO) --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4 border-b border-gray-100 pb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="inline-block w-3 h-3 rounded-full bg-gray-400"></span>
                            <h3 class="text-lg font-semibold text-gray-800">
                                Historial de servicio social finalizado
                            </h3>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            Estudiantes cuya fecha de conclusión ya expiró. Se conservan como historial del comedor.
                        </p>
                    </div>

                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 self-start sm:self-auto">
                        {{ $finished->count() }} {{ $finished->count() === 1 ? 'concluido' : 'concluidos' }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Estudiante
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Institución / Escuela
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Contacto
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Tarea que ejerció
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Periodo cumplido
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Estado
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($finished as $student)
                                <tr class="hover:bg-gray-50 text-gray-700">
                                    <td class="whitespace-nowrap px-6 py-3 text-sm font-medium text-gray-800">
                                        {{ trim("{$student->first_names} {$student->paternal_surname} {$student->maternal_surname}") }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-sm text-gray-600">
                                        {{ $student->institution }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-sm text-gray-500">
                                        <div>{{ $student->phone ?? 'Sin teléfono' }}</div>
                                        <div class="text-xs text-gray-400">{{ $student->email ?? 'Sin correo' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-sm text-gray-600">
                                        {{ $student->task }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-sm text-gray-500">
                                        {{ $student->start_date?->format('d/m/Y') }} — {{ $student->end_date?->format('d/m/Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-sm">
                                        <span class="inline-flex rounded-full bg-gray-200 px-3 py-1 text-xs font-medium text-gray-700">
                                            Finalizado
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-right text-sm">
                                        <a
                                            href="{{ route('personal.social-service.edit', $student) }}"
                                            class="font-medium text-refettorio hover:text-refettorio-dark"
                                        >
                                            Editar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-6 text-center text-sm text-gray-400">
                                        No hay registros de servicio social finalizados.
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