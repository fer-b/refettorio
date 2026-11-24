
@extends('layouts.app')

@section('title', 'Inicio | Refettorio')

@section('content')

<div class="min-h-screen flex flex-col">

    <!-- Barra de navegación -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="{{ url('/') }}" class="flex items-center">
                <img
                    src="{{ asset('images/refettorio_logo.png') }}"
                    alt="Refettorio Mérida"
                    class="h-12 md:h-14 w-auto"
                >
            </a>

            <a href="{{ route('login') }}"
               class="bg-refettorio hover:bg-refettorio-dark text-white
                      px-5 py-2.5 rounded-lg font-medium transition">
                Iniciar sesión
            </a>

        </div>
    </header>


    <!-- Contenido principal -->
    <main class="flex-grow flex items-center">

        <section class="max-w-7xl mx-auto px-6 py-20 w-full">

            <div class="max-w-3xl">

                <span class="inline-block bg-refettorio/15 text-refettorio-dark
                             px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    Gestión institucional
                </span>

                <h2 class="text-4xl md:text-6xl font-bold
                           text-gray-900 leading-tight mb-6">
                    Bienvenido a
                    <span class="text-refettorio">Refettorio</span>
                </h2>

                <p class="text-lg md:text-xl text-gray-600
                          leading-relaxed mb-8">
                    Plataforma de gestión institucional diseñada para
                    centralizar y organizar la información de candidatos
                    de servicio social, voluntarios, comensales, personal
                    e incidencias.
                </p>

                <a href="{{ route('login') }}"
                   class="inline-block bg-refettorio hover:bg-refettorio-dark
                          text-white px-7 py-3.5 rounded-lg
                          font-semibold transition">
                    Acceder al sistema
                </a>

            </div>

        </section>

    </main>


    <!-- Pie de página -->
    <footer class="bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center">

            <p class="text-sm text-gray-500">
                Refettorio - Sistema de gestión institucional
            </p>

        </div>
    </footer>

</div>

@endsection
