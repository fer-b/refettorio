@extends('layouts.app')

@section('title', 'Verificar invitado | Refettorio')

@section('content')
<div class="mx-auto max-w-3xl px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('guests.create') }}"
           class="text-sm font-medium text-refettorio hover:underline">
            ← Volver al registro
        </a>
    </div>

    <div class="rounded-xl border border-amber-300 bg-amber-50 p-6">
        <h1 class="text-xl font-bold text-amber-900">
            Posibles invitados duplicados
        </h1>

        <p class="mt-2 text-sm text-amber-800">
            Encontramos fichas con los mismos nombres y apellidos.
            Revisa los siguientes registros antes de continuar.
        </p>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-4 py-3">ID interno</th>
                    <th class="px-4 py-3">Apellidos</th>
                    <th class="px-4 py-3">Nombre(s)</th>
                    <th class="px-4 py-3">Estado</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach ($matches as $match)
                    <tr>
                        <td class="px-4 py-3 font-semibold">
                            {{ $match->guest_code }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $match->paternal_surname }}
                            {{ $match->maternal_surname }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $match->first_names }}
                        </td>
                        <td class="px-4 py-3">
                            {{ $match->is_active ? 'Activo' : 'Inactivo' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="font-semibold text-gray-800">
            ¿Es una persona diferente?
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Si confirmas que se trata de otra persona, puedes continuar
            con el registro de la nueva ficha.
        </p>

        <form method="POST" action="{{ route('guests.store') }}" class="mt-5">
            @csrf

            @foreach ($data as $field => $value)
                <input type="hidden" name="{{ $field }}" value="{{ $value }}">
            @endforeach

            <input type="hidden" name="confirm_duplicate" value="1">

            <button type="submit"
                    class="rounded-lg bg-refettorio px-5 py-3 text-sm font-semibold text-white hover:bg-refettorio-dark">
                Confirmar que es otra persona y continuar
            </button>

            <a href="{{ route('guests.index') }}"
               class="ml-3 inline-block text-sm font-medium text-gray-600 hover:underline">
                Cancelar
            </a>
        </form>
    </div>

</div>
@endsection