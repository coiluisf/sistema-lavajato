@extends('layouts.app')

@section('title', 'Visão Geral - Fundação')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-50 to-teal-50 dark:from-blue-900 dark:to-teal-900 rounded-lg p-8 border border-blue-200 dark:border-blue-800">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            {{ config('app.name') }}
        </h1>
        <p class="text-gray-600 dark:text-gray-300 mb-4">
            Sistema em fase de fundação técnica
        </p>
        <div class="inline-block px-4 py-2 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-100 rounded-lg text-sm font-medium">
            ⚠️ Versão 0.1.0 — Fundação
        </div>
    </div>

    <!-- Status -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Versão</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">0.1.0</p>
                </div>
                <svg class="w-12 h-12 text-blue-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M13 7H7v6h6V7z"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Fase</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">0</p>
                </div>
                <svg class="w-12 h-12 text-green-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 1 1 0 000-2A4 4 0 000 5v10a4 4 0 004 4h12a4 4 0 004-4V5a4 4 0 00-8 0v10a1 1 0 11-2 0V5a2 2 0 00-2-2 1 1 0 000 2h2a1 1 0 100-2H4z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Locale</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">pt_BR</p>
                </div>
                <svg class="w-12 h-12 text-teal-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Timezone</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white truncate">São Paulo</p>
                </div>
                <svg class="w-12 h-12 text-orange-500 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">ℹ️ Sobre Esta Etapa</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-4">
                Você está acessando a <strong>Fase 0 — Fundação</strong> do Sistema Lava Jato.
            </p>
            <p class="text-gray-600 dark:text-gray-300 mb-4">
                Nesta fase, foram implementados:
            </p>
            <ul class="space-y-2 text-gray-600 dark:text-gray-300">
                <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Infraestrutura técnica (Laravel, Livewire, Tailwind)</li>
                <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Layout administrativo responsivo</li>
                <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Componentes UI essenciais</li>
                <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Documentação completa</li>
                <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Testes básicos</li>
                <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Estrutura modular preparada</li>
            </ul>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-blue-200 dark:border-blue-800">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">🚀 Próximos Passos</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-4">
                Os módulos comerciais ainda <strong>não foram implementados</strong>.
            </p>
            <p class="text-gray-600 dark:text-gray-300 mb-4">
                Próximas fases:
            </p>
            <ol class="space-y-2 text-gray-600 dark:text-gray-300 ml-4">
                <li><strong>Fase 1:</strong> Autenticação e usuários</li>
                <li><strong>Fase 2:</strong> Configurações do estabelecimento</li>
                <li><strong>Fase 3:</strong> Clientes e veículos</li>
                <li><strong>Fase 4+:</strong> Módulos operacionais (agenda, caixa, etc)</li>
            </ol>
        </div>
    </div>

    <!-- Menu Desabilitado -->
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">📋 Módulos (Desabilitados)</h2>
        <p class="text-gray-600 dark:text-gray-300 mb-6">
            Os itens abaixo estão disponíveis no menu lateral, mas ainda não foram implementados:
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                <p class="font-medium text-gray-700 dark:text-gray-300">📅 Agenda</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Agendamento de serviços</p>
            </div>
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                <p class="font-medium text-gray-700 dark:text-gray-300">👥 Clientes</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Gestão de clientes e veículos</p>
            </div>
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                <p class="font-medium text-gray-700 dark:text-gray-300">🛠️ Serviços</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Catálogo de serviços e preços</p>
            </div>
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                <p class="font-medium text-gray-700 dark:text-gray-300">💰 Caixa</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Abertura, movimentação e fechamento</p>
            </div>
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                <p class="font-medium text-gray-700 dark:text-gray-300">📊 Relatórios</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Análises e dashboards</p>
            </div>
            <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                <p class="font-medium text-gray-700 dark:text-gray-300">⚙️ Configurações</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Dados do estabelecimento</p>
            </div>
        </div>
    </div>

    <!-- Documentação -->
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">📚 Documentação</h2>
        <p class="text-gray-600 dark:text-gray-300 mb-6">
            Documentação completa está disponível no repositório:
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="#" class="block px-4 py-3 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900 rounded border border-blue-200 dark:border-blue-800">
                <p class="font-medium">PROJECT_SPEC.md</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Especificação completa do projeto</p>
            </a>
            <a href="#" class="block px-4 py-3 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900 rounded border border-blue-200 dark:border-blue-800">
                <p class="font-medium">ARCHITECTURE.md</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Arquitetura técnica e padrões</p>
            </a>
            <a href="#" class="block px-4 py-3 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900 rounded border border-blue-200 dark:border-blue-800">
                <p class="font-medium">ROADMAP.md</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Plano de implementação por fases</p>
            </a>
            <a href="#" class="block px-4 py-3 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900 rounded border border-blue-200 dark:border-blue-800">
                <p class="font-medium">CLAUDE.md</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Orientações para desenvolvimento</p>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center text-gray-500 dark:text-gray-400 text-sm py-8">
        <p>Sistema Lava Jato — Versão 0.1.0</p>
        <p>Fundação técnica concluída em 30/07/2026</p>
    </div>
</div>
@endsection
