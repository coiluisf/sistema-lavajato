@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
    <p class="text-gray-600 dark:text-gray-400 mt-2">Bem-vindo de volta, {{ auth()->user()->name }}!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Seu Cargo</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                    {{ auth()->user()->getRoleNames()->first() ?? 'Não atribuído' }}
                </p>
            </div>
            <div class="bg-blue-100 dark:bg-blue-900 rounded-lg p-3">
                <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Último Login</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                    @if(auth()->user()->last_login_at)
                        {{ auth()->user()->last_login_at->format('d/m/Y H:i') }}
                    @else
                        Primeira vez
                    @endif
                </p>
            </div>
            <div class="bg-green-100 dark:bg-green-900 rounded-lg p-3">
                <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Status</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                    @if(auth()->user()->status === 'active')
                        <span class="text-green-600 dark:text-green-400">Ativo</span>
                    @else
                        <span class="text-red-600 dark:text-red-400">Inativo</span>
                    @endif
                </p>
            </div>
            <div class="bg-yellow-100 dark:bg-yellow-900 rounded-lg p-3">
                <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="mt-8">
    <a href="{{ route('settings.index') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition">
        Ir para Configurações
    </a>
</div>
@endsection
