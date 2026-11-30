@extends('layouts.app')

@section('title', 'Registrar personal administrativo | Refettorio')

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
                            Personal administrativo · Nuevo registro
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('personal.administrative-staff.index') }}"
                    class="text-sm font-medium text-refettorio hover:text-refettorio-dark transition"
                >
                    Volver al listado
                </a>
            </div>
        </header>

        {{-- Contenido principal --}}
        <main class="max-w-3xl mx-auto px-6 py-10">

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">
                    Registrar miembro del personal administrativo
                </h2>
                <p class="mt-2 text-gray-600">
                    Captura los datos generales y la tarea que desempeña dentro de Refettorio.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                id="form-personal-administrativo"
                method="POST"
                action="{{ route('personal.administrative-staff.store') }}"
                class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm space-y-6"
            >
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="paternal_surname" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Apellido paterno <span class="text-red-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="paternal_surname"
                            name="paternal_surname"
                            value="{{ old('paternal_surname') }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                    </div>

                    <div>
                        <label for="maternal_surname" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Apellido materno
                        </label>
                        <input
                            type="text"
                            id="maternal_surname"
                            name="maternal_surname"
                            value="{{ old('maternal_surname') }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                    </div>
                </div>

                <div>
                    <label for="first_names" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Nombre(s) <span class="text-red-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="first_names"
                        name="first_names"
                        value="{{ old('first_names') }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Teléfono
                        </label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Ej. 9991234567"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Correo electrónico
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="correo@ejemplo.com"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                        >
                    </div>
                </div>

                <div>
                    <label for="task" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Tarea que desempeña <span class="text-red-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="task"
                        name="task"
                        value="{{ old('task') }}"
                        required
                        placeholder="Ej. Coordinación operativa, recepción o logística"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-refettorio focus:outline-none focus:ring-1 focus:ring-refettorio"
                    >
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a
                        href="{{ route('personal.administrative-staff.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                    >
                        Cancelar
                    </a>

                    <button
                        id="btn-guardar-personal"
                        type="submit"
                        class="rounded-lg bg-refettorio px-6 py-2.5 text-sm font-semibold text-white hover:bg-refettorio-dark transition"
                    >
                        Guardar registro
                    </button>
                </div>
            </form>

        </main>

        <footer class="text-center py-6 text-sm text-gray-500">
            Refettorio Mérida · Sistema de gestión institucional
        </footer>

    </div>

    <script>
        document.getElementById('form-personal-administrativo')?.addEventListener('submit', function () {
            const btn = document.getElementById('btn-guardar-personal');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
                btn.textContent = 'Guardando...';
            }
        });
    </script>

@endsection