<form action="{{ route('settings.update-estabelecimento') }}" method="POST" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label for="cep" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                CEP
            </label>
            <input
                type="text"
                name="cep"
                id="cep"
                value="{{ old('cep', $estabelecimento->cep_formatado) }}"
                placeholder="12345-678"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('cep')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="logradouro" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Logradouro
            </label>
            <input
                type="text"
                name="logradouro"
                id="logradouro"
                value="{{ old('logradouro', $estabelecimento->logradouro) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('logradouro')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label for="numero" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Número
            </label>
            <input
                type="text"
                name="numero"
                id="numero"
                value="{{ old('numero', $estabelecimento->numero) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('numero')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="complemento" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Complemento
            </label>
            <input
                type="text"
                name="complemento"
                id="complemento"
                value="{{ old('complemento', $estabelecimento->complemento) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('complemento')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="bairro" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Bairro
            </label>
            <input
                type="text"
                name="bairro"
                id="bairro"
                value="{{ old('bairro', $estabelecimento->bairro) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('bairro')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="cidade" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Cidade
            </label>
            <input
                type="text"
                name="cidade"
                id="cidade"
                value="{{ old('cidade', $estabelecimento->cidade) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('cidade')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="estado" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Estado (UF)
            </label>
            <input
                type="text"
                name="estado"
                id="estado"
                value="{{ old('estado', $estabelecimento->estado) }}"
                maxlength="2"
                placeholder="SP"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white uppercase"
            >
            @error('estado')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="referencia" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Referência
            </label>
            <input
                type="text"
                name="referencia"
                id="referencia"
                value="{{ old('referencia', $estabelecimento->referencia) }}"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('referencia')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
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
