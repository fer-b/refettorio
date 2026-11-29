
@extends('layouts.app')

@section('title', 'Catálogo de parentescos | Refettorio')

@section('content')

<div class="min-h-screen bg-gray-50">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <h1 class="text-2xl font-semibold text-gray-800">
                Catálogo de parentescos
            </h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8 space-y-6">

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-4">Agregar parentesco</h2>

            <form method="POST" action="{{ route('guests.kinship-types.store') }}"
                class="flex flex-col sm:flex-row gap-3">
                @csrf

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nombre del parentesco"
                    maxlength="100"
                    required
                    class="flex-1 rounded-md border-gray-300 shadow-sm"
                >

                <button type="submit"
                    class="px-4 py-2 bg-refettorio text-white rounded-md hover:underline cursor-pointer">
                    Agregar
                </button>
            </form>

            @error('name')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-4">Parentescos registrados</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">
                                Parentesco
                            </th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">
                                Estado
                            </th>
                            <th class="px-4 py-3 text-right text-sm font-medium text-gray-600">
                                Acción
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($kinshipTypes as $kinshipType)
                            <tr>
                                <td class="px-4 py-3">{{ $kinshipType->name }}</td>

                                <td class="px-4 py-3">
                                    {{ $kinshipType->is_active ? 'Activo' : 'Inactivo' }}
                                </td>

                                <td class="px-4 py-3 text-right">
                                    <form method="POST"
                                        action="{{ route('guests.kinship-types.change-status', $kinshipType) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="text-white cursor-pointer rounded-md px-4 py-2 bg-red-600 hover:bg-red-800">
                                            {{ $kinshipType->is_active ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                    No hay parentescos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('guests.index') }}"
            class="bg-refettorio rounded-md px-4 py-2 inline-block text-white hover:underline">
            Volver al padrón de invitados
        </a>

    </main>
</div>

@endsection
