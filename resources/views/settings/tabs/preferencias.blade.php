<form action="{{ route('settings.update-configuracao') }}" method="POST" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="fuso_horario" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Fuso Horário <span class="text-red-500">*</span>
            </label>
            <select
                name="fuso_horario"
                id="fuso_horario"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('fuso_horario') border-red-500 @enderror"
                required
            >
                <option value="">Selecionar...</option>
                <optgroup label="Brasil">
                    <option value="America/Manaus" @selected(old('fuso_horario', $configuracao->fuso_horario) === 'America/Manaus')>Manaus (AM)</option>
                    <option value="America/Sao_Paulo" @selected(old('fuso_horario', $configuracao->fuso_horario) === 'America/Sao_Paulo')>São Paulo (SP)</option>
                    <option value="America/Bahia" @selected(old('fuso_horario', $configuracao->fuso_horario) === 'America/Bahia')>Bahia (BA)</option>
                    <option value="America/Fortaleza" @selected(old('fuso_horario', $configuracao->fuso_horario) === 'America/Fortaleza')>Fortaleza (CE)</option>
                </optgroup>
            </select>
            @error('fuso_horario')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="idioma" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Idioma
            </label>
            <select
                name="idioma"
                id="idioma"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
                <option value="pt_BR" @selected(old('idioma', $configuracao->idioma) === 'pt_BR')>Português (Brasil)</option>
                <option value="en" @selected(old('idioma', $configuracao->idioma) === 'en')>English</option>
            </select>
            @error('idioma')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="formato_data" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Formato de Data <span class="text-red-500">*</span>
            </label>
            <select
                name="formato_data"
                id="formato_data"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('formato_data') border-red-500 @enderror"
                required
            >
                <option value="dd/mm/aaaa" @selected(old('formato_data', $configuracao->formato_data) === 'dd/mm/aaaa')>Dia/Mês/Ano (31/12/2026)</option>
                <option value="mm/dd/aaaa" @selected(old('formato_data', $configuracao->formato_data) === 'mm/dd/aaaa')>Mês/Dia/Ano (12/31/2026)</option>
                <option value="aaaa-mm-dd" @selected(old('formato_data', $configuracao->formato_data) === 'aaaa-mm-dd')>Ano-Mês-Dia (2026-12-31)</option>
            </select>
            @error('formato_data')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="formato_hora" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Formato de Hora <span class="text-red-500">*</span>
            </label>
            <select
                name="formato_hora"
                id="formato_hora"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('formato_hora') border-red-500 @enderror"
                required
            >
                <option value="24h" @selected(old('formato_hora', $configuracao->formato_hora) === '24h')>24 horas (14:30)</option>
                <option value="12h" @selected(old('formato_hora', $configuracao->formato_hora) === '12h')>12 horas (2:30 PM)</option>
            </select>
            @error('formato_hora')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="flex items-center cursor-pointer">
                <input
                    type="checkbox"
                    name="exibir_segundos"
                    value="1"
                    @checked(old('exibir_segundos', $configuracao->exibir_segundos))
                    class="w-5 h-5 text-blue-600 rounded dark:bg-gray-700"
                >
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Exibir segundos</span>
            </label>
            @error('exibir_segundos')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tema_visual" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Tema Visual
            </label>
            <select
                name="tema_visual"
                id="tema_visual"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
                <option value="">Automático</option>
                <option value="light" @selected(old('tema_visual', $configuracao->tema_visual) === 'light')>Claro</option>
                <option value="dark" @selected(old('tema_visual', $configuracao->tema_visual) === 'dark')>Escuro</option>
            </select>
            @error('tema_visual')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="itens_por_pagina" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Itens por Página <span class="text-red-500">*</span>
        </label>
        <select
            name="itens_por_pagina"
            id="itens_por_pagina"
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('itens_por_pagina') border-red-500 @enderror"
            required
        >
            <option value="10" @selected(old('itens_por_pagina', $configuracao->itens_por_pagina) == 10)>10 itens</option>
            <option value="15" @selected(old('itens_por_pagina', $configuracao->itens_por_pagina) == 15)>15 itens</option>
            <option value="20" @selected(old('itens_por_pagina', $configuracao->itens_por_pagina) == 20)>20 itens</option>
            <option value="25" @selected(old('itens_por_pagina', $configuracao->itens_por_pagina) == 25)>25 itens</option>
            <option value="50" @selected(old('itens_por_pagina', $configuracao->itens_por_pagina) == 50)>50 itens</option>
        </select>
        @error('itens_por_pagina')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="moeda" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Moeda
        </label>
        <select
            name="moeda"
            id="moeda"
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
        >
            <option value="BRL" @selected(old('moeda', $configuracao->moeda) === 'BRL')>Real (R$)</option>
        </select>
        @error('moeda')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex justify-end">
        <button
            type="submit"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium"
        >
            Salvar
        </button>
    </div>
</form>
