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

<body class="bg-surface">
    <div class="min-h-screen flex items-center justify-center p-8 relative overflow-hidden">

        <!-- Elementos decorativos soltos na página, não um painel separado -->
        <i class="fas fa-ruler-combined absolute top-16 right-24 text-ateliah-200 text-5xl rotate-12"></i>
        <i class="fas fa-scissors absolute bottom-24 right-32 text-ateliah-200 text-4xl -rotate-12"></i>

        <div class="w-full max-w-sm relative z-10">
            <img src="{{ asset('img/logo-ateliah.png') }}?v={{ file_exists(public_path('img/logo-ateliah.png')) ? filemtime(public_path('img/logo-ateliah.png')) : '1' }}" alt="Ateliah — Organize seu ateliê do pedido à entrega" class="w-64 mb-8">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-error/10 border border-error text-error rounded-xl" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="usuario" class="block text-sm font-medium text-ateliah-900">Usuário</label>
                    <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}"
                        autocomplete="username"
                        class="w-full h-12 px-4 mt-1 bg-white border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500 transition duration-200 ease-in-out"
                        required autofocus>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-ateliah-900">Senha</label>
                    <div class="relative mt-1">
                        <input type="password" id="password" name="password"
                            autocomplete="current-password"
                            class="w-full h-12 px-4 pr-11 bg-white border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500 transition duration-200 ease-in-out"
                            required>
                        <button type="button" id="toggle-password"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="toggle-password-icon"></i>
                        </button>
                    </div>
                    <a href="{{ route('password.request') }}" class="inline-block mt-2 text-sm text-primary hover:underline">
                        Esqueci minha senha
                    </a>
                </div>

                <div>
                    <button type="submit"
                        class="w-full h-12 px-5 text-white bg-primary rounded-xl font-medium shadow-sm hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition duration-300 ease-in-out">
                        Entrar
                    </button>
                </div>
            </form>

            <p class="mt-8 text-sm text-ateliah-700 flex items-center gap-2">
                <i class="fas fa-leaf text-ateliah-300"></i>
                Cada peça tem uma história.
            </p>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggle-password-icon');
        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>

</html>
