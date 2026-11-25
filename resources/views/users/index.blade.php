
@extends('layouts.app')

@section('title', 'Gestión de usuarios | Refettorio')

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
                            Gestión de usuarios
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
                        Usuarios del sistema
                    </h2>

                    <p class="mt-2 text-gray-600">
                        Consulta y administra las cuentas de acceso a Refettorio.
                    </p>
                </div>

                <a
                    href="{{ route('users.create') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                >
                    Crear usuario
                </a>

            </div>

            {{-- Mensaje de confirmación --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tabla de usuarios --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Nombre
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Correo electrónico
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Rol
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse ($users as $user)

                                <tr class="hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                        {{ $user->name }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            {{ $user->role->nombre }}
                                        </span>
                                    </td>

                                    
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm">

                                        @can('update', $user)
                                            <a
                                                href="{{ route('users.edit', $user) }}"
                                                class="font-medium text-refettorio hover:text-refettorio-dark"
                                            >
                                                Editar
                                            </a>
                                        @endcan

                                        @can('delete', $user)
                                            <form
                                                method="POST"
                                                action="{{ route('users.destroy', $user) }}"
                                                class="inline-block ml-3"
                                                onsubmit="return confirm('¿Estás seguro de eliminar esta cuenta?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="font-medium text-red-600 hover:text-red-800"
                                                >
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endcan

                                        @cannot('update', $user)
                                            @cannot('delete', $user)
                                                <span class="text-xs text-gray-400">
                                                    Sin acciones disponibles
                                                </span>
                                            @endcannot
                                        @endcannot

                                    </td>


                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="border-t border-gray-200 px-6 py-4 text-sm text-gray-500">
                    Total de usuarios visibles: {{ $users->count() }}
                </div>

            </div>

        </main>

        {{-- Pie de página --}}
        <footer class="text-center py-6 text-sm text-gray-500">
            Refettorio Mérida · Sistema de gestión institucional
        </footer>

    </div>

@endsection
