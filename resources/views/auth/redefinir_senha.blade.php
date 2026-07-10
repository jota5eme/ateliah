<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ateliah - Redefinir senha</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-surface bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('img/login/background.png') }}')">
    <div class="min-h-screen flex items-center justify-center p-8 relative overflow-hidden">

        <div class="w-full max-w-sm relative z-10">
            <img src="{{ asset('img/logo-ateliah.png') }}?v={{ file_exists(public_path('img/logo-ateliah.png')) ? filemtime(public_path('img/logo-ateliah.png')) : '1' }}" alt="Ateliah" class="w-64 mb-8 mx-auto block">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-error/10 border border-error text-error rounded-xl" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-ateliah-900">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                        class="w-full h-12 px-4 mt-1 bg-white border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500 transition duration-200 ease-in-out"
                        required autofocus>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-ateliah-900">Nova senha</label>
                    <input type="password" id="password" name="password"
                        class="w-full h-12 px-4 mt-1 bg-white border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500 transition duration-200 ease-in-out"
                        required minlength="8">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-ateliah-900">Confirmar nova senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="w-full h-12 px-4 mt-1 bg-white border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500 transition duration-200 ease-in-out"
                        required minlength="8">
                </div>

                <div>
                    <button type="submit"
                        class="w-full h-12 px-5 text-white bg-primary rounded-xl font-medium shadow-sm hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition duration-300 ease-in-out">
                        <i class="fas fa-key mr-2"></i>Redefinir senha
                    </button>
                </div>
            </form>

            <p class="mt-8 text-sm text-center">
                <a href="{{ route('login') }}" class="text-primary hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i>Voltar para o login
                </a>
            </p>
        </div>
    </div>
</body>

</html>
