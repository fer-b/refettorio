
@extends('layouts.app')

@section('title', 'Iniciar sesión | Refettorio')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-50 px-6 py-12">

    <div class="w-full max-w-md">

        <!-- Logotipo -->
        <div class="text-center mb-8">
            <a href="{{ url('/') }}">
                <img
                    src="{{ asset('images/refettorio_logo.png') }}"
                    alt="Refettorio Mérida"
                    class="h-20 w-auto mx-auto mb-6"
                >
            </a>

            <h1 class="text-3xl font-bold text-gray-900">
                Bienvenido
            </h1>

            <p class="text-gray-500 mt-2">
                Ingresa tus credenciales para acceder al sistema
            </p>
        </div>

        <!-- Formulario -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">

            @if (session('status'))
                <div class="mb-5 rounded-lg bg-green-50 border border-green-200
                            px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <!-- @if ($errors->any())
                <div class="mb-5 rounded-lg bg-red-50 border border-red-200
                            px-4 py-3 text-sm text-red-700">
                    <p class="font-semibold mb-1">
                        No se pudo iniciar sesión.
                    </p>

                    <p>
                        Verifica tus credenciales e inténtalo nuevamente.
                    </p>
                </div>
            @endif -->

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf
                <!-- Nombre de usuario -->
                <div class="mb-5">
                    <label for="username"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre de usuario
                    </label>

                    <input
                        id="username"
                        type="text"
                        name="username"
                        aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                        aria-describedby="{{ $errors->has('username') ? 'username-error' : '' }}"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Ingresa tu nombre de usuario"
                        class="w-full rounded-lg border {{ $errors->has('username') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3
                            text-gray-800 placeholder-gray-400
                            focus:border-refettorio focus:ring-2
                            focus:ring-refettorio/20 outline-none transition"
                    >

                    @error('username')
                        <p id="username-error" class="text-sm text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <!-- Contraseña -->

                <div class="mb-5">
                    <label for="password"
                          class="block text-sm font-medium text-gray-700 mb-2">
                        Contraseña
                    </label>

                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}"
                            required
                            autocomplete="current-password"
                            placeholder="Ingresa tu contraseña"
                            class="w-full rounded-lg border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }} px-4 py-3 pr-16
                                  text-gray-800 placeholder-gray-400
                                  focus:border-refettorio focus:ring-2
                                  focus:ring-refettorio/20 outline-none transition"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute inset-y-0 right-0 px-4 text-sm font-medium
                                  text-refettorio hover:text-refettorio-dark"
                            aria-label="Mostrar contraseña"
                            aria-pressed="false"
                        >
                            Mostrar
                        </button>
                    </div>

                    @error('password')
                      <p id="password-error" class="text-sm text-red-600 mt-2">
                        {{ $message }}
                      </p>
                    @enderror
                </div>


                <!-- Recordar sesión -->
                <div class="flex items-center mb-6">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded border-gray-300
                               text-refettorio focus:ring-refettorio"
                    >

                    <label for="remember"
                           class="ml-2 text-sm text-gray-600">
                        Recordarme
                    </label>
                </div>

                <!-- Botón -->
                <button
                    type="submit"
                    class="w-full bg-refettorio hover:bg-refettorio-dark
                           text-white font-semibold py-3 rounded-lg
                           transition duration-200"
                >
                    Iniciar sesión
                </button>

            </form>

        </div>

        <!-- Regresar al inicio -->
        <div class="text-center mt-6">
            <a href="{{ url('/') }}"
               class="text-sm text-gray-500 hover:text-refettorio transition">
                Volver a la página principal
            </a>
        </div>

        <!-- Pie de página -->
        <p class="text-center text-xs text-gray-400 mt-8">
            Refettorio Mérida · Sistema de gestión institucional
        </p>

    </div>

</div>


<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {
        const isPasswordHidden = passwordInput.type === 'password';

        passwordInput.type = isPasswordHidden ? 'text' : 'password';

        togglePassword.textContent = isPasswordHidden ? 'Ocultar' : 'Mostrar';

        togglePassword.setAttribute(
            'aria-label',
            isPasswordHidden ? 'Ocultar contraseña' : 'Mostrar contraseña'
        );

        togglePassword.setAttribute(
            'aria-pressed',
            isPasswordHidden ? 'true' : 'false'
        );
    });
</script>

@endsection
