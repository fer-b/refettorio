@extends('layouts.app')

@section('title', 'Cambiar contraseña | Refettorio')

@section('content')
<div class="flex min-h-screen items-center justify-center px-4 py-10">
    <div class="w-full max-w-md rounded-xl bg-white p-8 shadow-sm">

        <h1 class="mb-2 text-2xl font-semibold text-gray-800">
            Cambiar contraseña
        </h1>

        <p class="mb-6 text-sm text-gray-600">
            Para continuar utilizando Refettorio, debes establecer una nueva contraseña.
        </p>

        <form method="POST" action="{{ route('user-password.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1 block text-sm font-medium text-gray-700">
                    Contraseña temporal actual
                </label>
                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                    autofocus
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none"
                >
                @error('current_password', 'updatePassword')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-gray-700">
                    Nueva contraseña
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none"
                >
                @error('password', 'updatePassword')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">
                    Confirmar nueva contraseña
                </label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-gray-500 focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-gray-800 px-4 py-2.5 font-medium text-white hover:bg-gray-700"
            >
                Guardar nueva contraseña
            </button>
        </form>

    </div>
</div>
@endsection
