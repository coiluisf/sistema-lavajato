@extends('layouts.guest')

@section('title', 'Esqueci Minha Senha')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md space-y-8">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ config('app.name') }}</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Redefinir Senha</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg">
                    <p class="text-sm text-green-800 dark:text-green-200">
                        {{ session('status') }}
                    </p>
                </div>
            @endif

            <p class="text-sm text-gray-600 dark:text-gray-400 text-center">
                Informe o e-mail associado à sua conta para receber um link de redefinição de senha.
            </p>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        E-mail
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('email') border-red-500 @enderror"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    Enviar Link de Redefinição
                </button>
            </form>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm">
                    Voltar para login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
