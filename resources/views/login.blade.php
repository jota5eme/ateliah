<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ateliah - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background-image: url('{{ asset('img/login.png') }}');"
    class="bg-cover bg-center bg-no-repeat">
    <div class="flex items-center justify-center min-h-screen bg-white/18  p-1">
        <div class="w-full max-w-md px-8 py-10 rounded-2xl bg-white/50 backdrop-blur p-6  shadow-md">
            <div class="flex justify-center mb-8">
                <img src="{{ asset('img/logo.svg') }}" alt="Logo Ateliah - Sistema de Gerenciamento" class="w-64 h-64">
            </div>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf <!-- Token CSRF do Laravel -->

                <div>
                    <label for="usuario" class="block text-sm font-medium ">Usuario</label>
                    <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}"
                        class="w-full px-5 py-3 mt-1 border text-sm border-gray-500 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-400 transition duration-200 ease-in-out"
                        required autofocus>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-#2E2E2E">Senha</label>
                    <input type="password" id="password" name="password"
                        class="w-full px-5 py-3 mt-1 border border-gray-500 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-400 transition duration-200 ease-in-out"
                        required>
                    <a href="{{ route('password.request') }}" class="block mt-2 text-sm text-indigo-700 hover:underline">
                        Esqueci minha senha
                    </a>
                </div>

                <div>
                    <button type="submit"
                        class=" color-#6C4AB6 w-full px-5 py-3 text-white bg-indigo-600 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-300 ease-in-out">
                        <i class="fas fa-sign-in-alt mr-2"></i>

                        Entrar
                    </button>
                </div>
            </form>

            <p class="mt-8 text-sm text-center text-gray-700">
                © {{ date('Y') }} Ateliah - Sistema de Gerenciamento
            </p>
        </div>
    </div>
</body>

</html>
