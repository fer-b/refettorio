
@extends('layouts.app')

@section('title', 'Crear usuario | Refettorio')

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
                    href="{{ route('users.index') }}"
                    class="text-sm font-medium text-refettorio hover:text-refettorio-dark transition"
                >
                    Volver a usuarios
                </a>

            </div>
        </header>

        {{-- Formulario --}}
        <main class="max-w-3xl mx-auto px-6 py-10">

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">
                    Crear nueva cuenta
                </h2>

                <p class="mt-2 text-gray-600">
                    Registra una cuenta y asigna el rol correspondiente.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6 sm:p-8">

                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    {{-- Nombre --}}
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre completo
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="255"
                            autocomplete="name"
                            class="w-full rounded-lg border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nombre de usuario --}}
                    <div class="mb-6">
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre de usuario
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            maxlength="50"
                            autocomplete="username"
                            class="w-full rounded-lg border {{ $errors->has('username') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >

                        @error('username')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-500">
                            Este nombre se utilizará para iniciar sesión en el sistema.
                        </p>
                    </div>

                    {{-- Correo electrónico --}}
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            maxlength="255"
                            autocomplete="email"
                            class="w-full rounded-lg border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Rol --}}
                    <div class="mb-6">
                        <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Rol del usuario
                        </label>

                        <select
                            id="role_id"
                            name="role_id"
                            required
                            class="w-full rounded-lg border {{ $errors->has('role_id') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 bg-white focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                            <option value="">Selecciona un rol</option>

                            @foreach ($roles as $role)
                                <option
                                    value="{{ $role->id }}"
                                    @selected(old('role_id') == $role->id)
                                >
                                    {{ $role->nombre }}
                                </option>
                            @endforeach

                        </select>

                        @error('role_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Fecha de inicio de vigencia --}}
<div class="mb-6">
    <label for="fecha_inicio_vigencia" class="block text-sm font-medium text-gray-700 mb-2">
        Fecha de inicio de vigencia
    </label>

    <input
        type="date"
        id="fecha_inicio_vigencia"
        name="fecha_inicio_vigencia"
        value="{{ old('fecha_inicio_vigencia') }}"
        required
        class="w-full rounded-lg border {{ $errors->has('fecha_inicio_vigencia') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
    >

    @error('fecha_inicio_vigencia')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

                    {{-- Fecha de fin de vigencia --}}
                    <div class="mb-6">
                        <label for="fecha_fin_vigencia" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de fin de vigencia
                        </label>

                        <input
                            type="date"
                            id="fecha_fin_vigencia"
                            name="fecha_fin_vigencia"
                            value="{{ old('fecha_fin_vigencia') }}"
                            class="w-full rounded-lg border {{ $errors->has('fecha_fin_vigencia') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >

                        @error('fecha_fin_vigencia')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-500">
                            La fecha de fin es obligatoria para Personal administrativo y Consulta. Los Administradores pueden tener vigencia indefinida.
                        </p>
                    </div>

                    {{-- Contraseña temporal --}}
                    <div class="mb-8 rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <h3 class="text-sm font-semibold text-blue-800">
                            Contraseña temporal
                        </h3>

                        <p class="mt-2 text-sm text-blue-700">
                            El sistema generará automáticamente una contraseña temporal al crear la cuenta.
                            El usuario deberá cambiarla durante su primer inicio de sesión.
                            La contraseña temporal tendrá una vigencia de 24 horas.
                        </p>
                    </div>

                    {{-- Botones --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                        <a
                            href="{{ route('users.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition"
                        >
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="inline-flex justify-center rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                        >
                            Crear usuario
                        </button>

                    </div>

                </form>

            </div>

        </main>

        {{-- Pie de página --}}
        <footer class="text-center py-6 text-sm text-gray-500">
            Refettorio Mérida · Sistema de gestión institucional
        </footer>

    </div>

@endsection
