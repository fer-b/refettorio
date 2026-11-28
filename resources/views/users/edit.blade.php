
@extends('layouts.app')

@section('title', 'Editar usuario | Refettorio')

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
                    Editar cuenta
                </h2>

                <p class="mt-2 text-gray-600">
                    Modifica la información de la cuenta seleccionada.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6 sm:p-8">

                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nombre --}}
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre completo
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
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
                            value="{{ old('username', $user->username) }}"
                            required
                            maxlength="50"
                            autocomplete="username"
                            class="w-full rounded-lg border {{ $errors->has('username') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >

                        @error('username')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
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
                            value="{{ old('email', $user->email) }}"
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
                                    @selected(old('role_id', $user->role_id) == $role->id)
                                >
                                    {{ $role->nombre }}
                                </option>
                            @endforeach

                        </select>

                        @error('role_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Vigencia de la cuenta --}}
                    <div class="mb-6">
                        <label for="fecha_inicio_vigencia" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de inicio de vigencia
                        </label>

                        <input
                            type="date"
                            id="fecha_inicio_vigencia"
                            name="fecha_inicio_vigencia"
                            value="{{ old('fecha_inicio_vigencia', $user->fecha_inicio_vigencia?->format('Y-m-d')) }}"
                            required
                            class="w-full rounded-lg border {{ $errors->has('fecha_inicio_vigencia') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3"
                        >

                        @error('fecha_inicio_vigencia')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label for="fecha_fin_vigencia" class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de fin de vigencia
                        </label>

                        <input
                            type="date"
                            id="fecha_fin_vigencia"
                            name="fecha_fin_vigencia"
                            value="{{ old('fecha_fin_vigencia', $user->fecha_fin_vigencia?->format('Y-m-d')) }}"
                            class="w-full rounded-lg border {{ $errors->has('fecha_fin_vigencia') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3"
                        >

                        @error('fecha_fin_vigencia')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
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
                            Guardar cambios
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
