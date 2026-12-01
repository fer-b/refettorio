
@extends('layouts.app')

@section('title', 'Invitados | Refettorio')

@section('content')

<div class="min-h-screen bg-gray-50">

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
                        Gestión de invitados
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

    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">
                Padrón de invitados
            </h2>

            <p class="mt-2 text-gray-600">
                Consulta y gestión de las fichas de invitados del Refettorio.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Resumen del día --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">

            <div class="rounded-xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Total de invitados registrados</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $guests->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5">
                <p class="text-sm text-gray-500">Asistencias válidas de hoy</p>
                <p class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $totalAttendancesToday }}
                </p>
            </div>

        </section>

        {{-- Búsqueda --}}
        <section class="rounded-xl border border-gray-200 bg-white p-6 mb-8">

            <form method="GET" action="{{ route('guests.index') }}">

                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                    Buscar invitado
                </label>

                <div class="flex flex-col sm:flex-row gap-3">

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Nombre, apellidos o ID interno"
                        class="flex-1 rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                    >

                    <button
                        type="submit"
                        class="rounded-lg bg-refettorio px-6 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                    >
                        Buscar
                    </button>

                    @if ($search !== '')
                        <a
                            href="{{ route('guests.index') }}"
                            class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
                        >
                            Limpiar
                        </a>
                    @endif

                </div>

            </form>

        </section>

        {{-- Padrón --}}
        <div class="mt-4 mb-4 flex flex-wrap gap-3">
            <a
                href="{{ route('guests.create') }}"
                class="inline-flex items-center rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
            >
                Nuevo invitado
            </a>

            @if (auth()->user()->role && in_array(auth()->user()->role->nombre, ['Super Administrador', 'Consulta']))
                <a
                    href="{{ route('guests.kinship-types') }}"
                    class="inline-flex items-center rounded-lg border border-refettorio px-5 py-3 text-sm font-semibold text-refettorio hover:bg-gray-100 transition"
                >
                    Administrar parentescos
                </a>
            @endif

            <a href="{{ route('operations.incidents.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                Ver incidencias
            </a>
        </div>
        
        <section class="rounded-xl border border-gray-200 bg-white overflow-hidden">

            <div class="border-b border-gray-200 px-6 py-5">
                <h3 class="text-lg font-semibold text-gray-800">
                    Listado de invitados
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Se muestran invitados activos e inactivos.
                </p>
            </div>

            @if ($guests->isEmpty())

                <div class="px-6 py-12 text-center">
                    <p class="text-gray-500">
                        No se encontraron invitados.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-6 py-4 font-semibold">ID interno</th>
                                <th class="px-6 py-4 font-semibold">Apellidos</th>
                                <th class="px-6 py-4 font-semibold">Nombre(s)</th>
                                <th class="px-6 py-4 font-semibold">Edad</th>
                                <th class="px-6 py-4 font-semibold">Estado</th>
                                <th class="px-4 py-3 text-left">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @foreach ($guests as $guest)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $guest->guest_code }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $guest->paternal_surname }}
                                        {{ $guest->maternal_surname }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $guest->first_names }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-700">
                                        {{ $guest->age !== null ? $guest->age . ' años' : 'No registrada' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($guest->is_active)
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Activo
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex flex-col items-start gap-2">

                                            <a href="{{ route('guests.show', $guest) }}"
                                                class="font-semibold text-refettorio hover:underline">
                                                Ver perfil
                                            </a>

                                            @if ($guest->is_active)
                                                @if ($guest->attended_today)
                                                    <span class="text-xs font-medium text-green-700">
                                                        Asistencia registrada hoy
                                                    </span>
                                                @else
                                                    <form action="{{ route('guests.attendances.store', $guest) }}" method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white hover:bg-green-400 hover:text-black cursor-pointer">
                                                            Registrar asistencia
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif

                                        </div>
                                    </td>
                                    
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

    </main>

</div>

@endsection
