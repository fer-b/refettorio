
@extends('layouts.app')

@section('title', 'Panel de control | Refettorio')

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
                            Sistema de gestión institucional
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="text-sm font-medium text-refettorio hover:text-refettorio-dark transition"
                    >
                        Cerrar sesión
                    </button>
                </form>

            </div>
        </header>

        {{-- Contenido principal --}}
        <main class="max-w-7xl mx-auto px-6 py-10">

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">
                    Bienvenido, {{ auth()->user()->name }}
                </h2>

                <p class="mt-2 text-gray-600">
                    Desde este panel podrás acceder a las herramientas de gestión de Refettorio.
                </p>
            </div>

            {{-- Módulos institucionales --}}
            <section>
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Gestión institucional
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    
                    {{-- Servicio social --}}
                    @if (in_array(auth()->user()->role->nombre, ['Super Administrador', 'Administrador', 'Personal administrativo']))

                        <div class="bg-white rounded-xl border border-gray-200 p-6">
                            <h4 class="font-semibold text-gray-800 mb-2">
                                Servicio social
                            </h4>
                            <p class="text-sm text-gray-500">
                                Gestión de candidatos de servicio social.
                            </p>
                        </div>

                    @endif

                    {{-- Voluntarios --}}
                    @if (in_array(auth()->user()->role->nombre, ['Super Administrador', 'Administrador', 'Personal administrativo']))

                        <a href="{{ route('volunteers.index') }}"
                        class="block bg-white rounded-xl border border-gray-200 p-6 transition hover:border-indigo-300 hover:shadow-sm">
                            <h4 class="font-semibold text-gray-800 mb-2">
                                Voluntarios
                            </h4>
                            <p class="text-sm text-gray-500">
                                Registro diario e historial de voluntarios.
                            </p>
                        </a>

                    @endif

                    {{-- Comensales --}}
                    @if (in_array(auth()->user()->role->nombre, ['Super Administrador', 'Administrador', 'Personal administrativo', 'Consulta']))

                        <div class="bg-white rounded-xl border border-gray-200 p-6">
                            <h4 class="font-semibold text-gray-800 mb-2">
                                Comensales
                            </h4>
                            <p class="text-sm text-gray-500">
                                Registro de invitados y gestión de comensales.
                            </p>
                        </div>

                    @endif

                    {{-- Personal e Incidencias --}}
                    @if (in_array(auth()->user()->role->nombre, ['Super Administrador', 'Administrador', 'Personal administrativo']))

                        <div class="bg-white rounded-xl border border-gray-200 p-6">
                            <h4 class="font-semibold text-gray-800 mb-2">
                                Personal
                            </h4>
                            <p class="text-sm text-gray-500">
                                Administración del personal institucional.
                            </p>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 p-6">
                            <h4 class="font-semibold text-gray-800 mb-2">
                                Incidencias
                            </h4>
                            <p class="text-sm text-gray-500">
                                Registro y seguimiento de incidencias.
                            </p>
                        </div>

                    @endif

                    {{-- Usuarios --}}
                    @if (in_array(auth()->user()->role->nombre, ['Super Administrador', 'Administrador']))

                        <div class="bg-white rounded-xl border border-gray-200 p-6">
                            <h4 class="font-semibold text-gray-800 mb-2">
                                Usuarios
                            </h4>
                            <p class="text-sm text-gray-500">
                                Gestión de cuentas y accesos al sistema.
                            </p>
                        </div>

                    @endif

                </div>

            </section>

        </main>

        {{-- Pie de página --}}
        <footer class="text-center py-6 text-sm text-gray-500">
            Refettorio Mérida · Sistema de gestión institucional
        </footer>

    </div>

@endsection
