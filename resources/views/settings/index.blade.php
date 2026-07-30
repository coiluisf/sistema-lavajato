@extends('layouts.app')

@section('title', 'Configurações')

@section('content')
<div class="py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Configurações do Estabelecimento</h1>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-200 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
            <div class="border-b border-gray-200 dark:border-gray-700">
                <nav class="flex flex-col sm:flex-row -mb-px overflow-x-auto" aria-label="Tabs">
                    <button onclick="showTab('dados-gerais')" class="tab-btn active px-4 py-3 border-b-2 border-blue-500 font-medium text-sm text-blue-600 dark:text-blue-400">
                        Dados Gerais
                    </button>
                    <button onclick="showTab('endereco')" class="tab-btn px-4 py-3 border-b-2 border-transparent font-medium text-sm text-gray-600 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-600">
                        Endereço
                    </button>
                    <button onclick="showTab('contatos')" class="tab-btn px-4 py-3 border-b-2 border-transparent font-medium text-sm text-gray-600 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-600">
                        Contatos
                    </button>
                    <button onclick="showTab('horarios')" class="tab-btn px-4 py-3 border-b-2 border-transparent font-medium text-sm text-gray-600 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-600">
                        Horários
                    </button>
                    <button onclick="showTab('aparencia')" class="tab-btn px-4 py-3 border-b-2 border-transparent font-medium text-sm text-gray-600 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-600">
                        Aparência
                    </button>
                    <button onclick="showTab('recibos')" class="tab-btn px-4 py-3 border-b-2 border-transparent font-medium text-sm text-gray-600 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-600">
                        Recibos
                    </button>
                    <button onclick="showTab('preferencias')" class="tab-btn px-4 py-3 border-b-2 border-transparent font-medium text-sm text-gray-600 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-600">
                        Preferências
                    </button>
                </nav>
            </div>

            <div class="p-6">
                <!-- Dados Gerais -->
                <div id="dados-gerais" class="tab-content">
                    @include('settings.tabs.dados-gerais')
                </div>

                <!-- Endereço -->
                <div id="endereco" class="tab-content hidden">
                    @include('settings.tabs.endereco')
                </div>

                <!-- Contatos -->
                <div id="contatos" class="tab-content hidden">
                    @include('settings.tabs.contatos')
                </div>

                <!-- Horários -->
                <div id="horarios" class="tab-content hidden">
                    @include('settings.tabs.horarios')
                </div>

                <!-- Aparência -->
                <div id="aparencia" class="tab-content hidden">
                    @include('settings.tabs.aparencia')
                </div>

                <!-- Recibos -->
                <div id="recibos" class="tab-content hidden">
                    @include('settings.tabs.recibos')
                </div>

                <!-- Preferências -->
                <div id="preferencias" class="tab-content hidden">
                    @include('settings.tabs.preferencias')
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.add('hidden');
        });

        // Remove active state from all buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
            btn.classList.add('border-transparent', 'text-gray-600', 'dark:text-gray-400');
        });

        // Show selected tab
        document.getElementById(tabName).classList.remove('hidden');

        // Highlight selected button
        event.target.classList.add('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        event.target.classList.remove('border-transparent', 'text-gray-600', 'dark:text-gray-400');
    }
</script>
@endsection
