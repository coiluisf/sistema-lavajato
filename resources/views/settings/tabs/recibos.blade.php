<form action="{{ route('settings.update-recibos') }}" method="POST" class="space-y-6">
    @csrf

    <div>
        <label for="nome_exibido" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Nome Exibido no Recibo
        </label>
        <input
            type="text"
            name="nome_exibido"
            id="nome_exibido"
            value="{{ old('nome_exibido', $recibos->nome_exibido) }}"
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('nome_exibido') border-red-500 @enderror"
        >
        @error('nome_exibido')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 space-y-4">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Dados a Exibir</h3>

        <div class="space-y-3">
            <label class="flex items-center cursor-pointer">
                <input
                    type="checkbox"
                    name="exibir_documento"
                    value="1"
                    @checked(old('exibir_documento', $recibos->exibir_documento))
                    class="w-5 h-5 text-blue-600 rounded dark:bg-gray-700"
                >
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Exibir documento (CPF/CNPJ)</span>
            </label>

            <label class="flex items-center cursor-pointer">
                <input
                    type="checkbox"
                    name="exibir_telefone"
                    value="1"
                    @checked(old('exibir_telefone', $recibos->exibir_telefone))
                    class="w-5 h-5 text-blue-600 rounded dark:bg-gray-700"
                >
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Exibir telefone</span>
            </label>

            <label class="flex items-center cursor-pointer">
                <input
                    type="checkbox"
                    name="exibir_endereco"
                    value="1"
                    @checked(old('exibir_endereco', $recibos->exibir_endereco))
                    class="w-5 h-5 text-blue-600 rounded dark:bg-gray-700"
                >
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Exibir endereço</span>
            </label>

            <label class="flex items-center cursor-pointer">
                <input
                    type="checkbox"
                    name="exibir_logo"
                    value="1"
                    @checked(old('exibir_logo', $recibos->exibir_logo))
                    class="w-5 h-5 text-blue-600 rounded dark:bg-gray-700"
                >
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Exibir logo</span>
            </label>
        </div>
    </div>

    <div>
        <label for="mensagem_agradecimento" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Mensagem de Agradecimento
        </label>
        <textarea
            name="mensagem_agradecimento"
            id="mensagem_agradecimento"
            rows="3"
            placeholder="Ex: Obrigado por preferir nossos serviços!"
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('mensagem_agradecimento') border-red-500 @enderror"
        >{{ old('mensagem_agradecimento', $recibos->mensagem_agradecimento) }}</textarea>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Máximo 500 caracteres</p>
        @error('mensagem_agradecimento')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="texto_rodape" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Texto do Rodapé
        </label>
        <textarea
            name="texto_rodape"
            id="texto_rodape"
            rows="3"
            placeholder="Texto adicional para rodapé do recibo..."
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('texto_rodape') border-red-500 @enderror"
        >{{ old('texto_rodape', $recibos->texto_rodape) }}</textarea>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Máximo 500 caracteres</p>
        @error('texto_rodape')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="termos_observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Termos e Observações
        </label>
        <textarea
            name="termos_observacoes"
            id="termos_observacoes"
            rows="4"
            placeholder="Termos, observações ou avisos importantes..."
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('termos_observacoes') border-red-500 @enderror"
        >{{ old('termos_observacoes', $recibos->termos_observacoes) }}</textarea>
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Máximo 1000 caracteres</p>
        @error('termos_observacoes')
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
