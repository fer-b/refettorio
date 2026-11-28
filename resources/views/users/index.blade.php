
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

            {{-- Contraseña temporal generada --}}
            @if (session('temporary_password'))
                <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-4">
                    <h3 class="text-sm font-semibold text-blue-800">
                        Cuenta creada correctamente
                    </h3>

                    <p class="mt-2 text-sm text-blue-700">
                        Entrega esta contraseña temporal al usuario. Solo se mostrará esta vez.
                    </p>

                    <div class="mt-3 rounded-lg bg-white border border-blue-200 px-4 py-3">
                        <p class="text-xs font-medium text-gray-500">
                            Contraseña temporal
                        </p>

                        <p class="mt-1 font-mono text-lg font-semibold text-gray-900">
                            {{ session('temporary_password') }}
                        </p>
                    </div>

                    <p class="mt-2 text-xs text-blue-700">
                        Tiene una vigencia de 24 horas y deberá cambiarse en el primer inicio de sesión.
                    </p>
                </div>
            @endif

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

            {{-- Búsqueda de usuarios --}}
            <form method="GET" action="{{ route('users.index') }}" class="mb-6">
                <div class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Buscar por nombre, usuario o correo electrónico..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                    >

                    <button
                        type="submit"
                        class="rounded-lg bg-refettorio px-6 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                    >
                        Buscar
                    </button>

                    @if ($search !== '')
                        <a
                            href="{{ route('users.index') }}"
                            class="rounded-lg border border-gray-300 px-6 py-3 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                        >
                            Limpiar
                        </a>
                    @endif
                </div>
            </form>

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
                                    Nombre de usuario
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Correo electrónico
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Rol
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Estado
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Vigencia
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
                                        {{ $user->username }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                            {{ $user->role->nombre }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        @if ($user->fecha_fin_vigencia && $user->fecha_fin_vigencia->isBefore(today()))
                                            <span class="font-semibold text-orange-600">Vencida</span>
                                        @else
                                            {{ $user->estado }}
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $user->fecha_inicio_vigencia?->format('d/m/Y') ?? 'Sin definir' }}
                                        -
                                        {{ $user->fecha_fin_vigencia?->format('d/m/Y') ?? 'Indefinida' }}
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

                                        @can('resetPassword', $user)
                                            <form
                                                method="POST"
                                                action="{{ route('users.reset-password', $user) }}"
                                                class="inline-block ml-3"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="font-medium text-amber-600 hover:text-amber-800"
                                                    onclick="return confirm('¿Deseas restablecer la contraseña de esta cuenta?')"
                                                >
                                                    Restablecer contraseña
                                                </button>
                                            </form>
                                        @endcan

                                        @can('changeStatus', $user)
                                            <form
                                                method="POST"
                                                action="{{ route('users.status', $user) }}"
                                                class="inline-block ml-3"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="font-medium {{ $user->estado === 'Activa' ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800' }}"
                                                    onclick="return confirm('¿Deseas {{ $user->estado === 'Activa' ? 'inactivar' : 'activar' }} esta cuenta?')"
                                                >
                                                    {{ $user->estado === 'Activa' ? 'Inactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                        @endcan
                                    </td>


                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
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
