<form action="{{ route('settings.update-estabelecimento') }}" method="POST" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="nome_fantasia" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Nome Fantasia <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                name="nome_fantasia"
                id="nome_fantasia"
                value="{{ old('nome_fantasia', $estabelecimento->nome_fantasia) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('nome_fantasia') border-red-500 @enderror"
                required
            >
            @error('nome_fantasia')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="razao_social" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Razão Social
            </label>
            <input
                type="text"
                name="razao_social"
                id="razao_social"
                value="{{ old('razao_social', $estabelecimento->razao_social) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('razao_social')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="tipo_documento" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Tipo de Documento
            </label>
            <select
                name="tipo_documento"
                id="tipo_documento"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
                <option value="">Selecionar...</option>
                <option value="cpf" @selected(old('tipo_documento', $estabelecimento->tipo_documento) === 'cpf')>CPF</option>
                <option value="cnpj" @selected(old('tipo_documento', $estabelecimento->tipo_documento) === 'cnpj')>CNPJ</option>
            </select>
            @error('tipo_documento')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="documento" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Documento
            </label>
            <input
                type="text"
                name="documento"
                id="documento"
                value="{{ old('documento', $estabelecimento->documento) }}"
                placeholder="000.000.000-00 ou 00.000.000/0000-00"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('documento') border-red-500 @enderror"
            >
            @error('documento')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="inscricao_estadual" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Inscrição Estadual
            </label>
            <input
                type="text"
                name="inscricao_estadual"
                id="inscricao_estadual"
                value="{{ old('inscricao_estadual', $estabelecimento->inscricao_estadual) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('inscricao_estadual')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="inscricao_municipal" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Inscrição Municipal
            </label>
            <input
                type="text"
                name="inscricao_municipal"
                id="inscricao_municipal"
                value="{{ old('inscricao_municipal', $estabelecimento->inscricao_municipal) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('inscricao_municipal')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="responsavel" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Responsável
            </label>
            <input
                type="text"
                name="responsavel"
                id="responsavel"
                value="{{ old('responsavel', $estabelecimento->responsavel) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('responsavel')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="inicio_atividades" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Início das Atividades
            </label>
            <input
                type="date"
                name="inicio_atividades"
                id="inicio_atividades"
                value="{{ old('inicio_atividades', $estabelecimento->inicio_atividades?->format('Y-m-d')) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('inicio_atividades')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="descricao" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Descrição
        </label>
        <textarea
            name="descricao"
            id="descricao"
            rows="4"
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
        >{{ old('descricao', $estabelecimento->descricao) }}</textarea>
        @error('descricao')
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
