<form action="{{ route('settings.update-estabelecimento') }}" method="POST" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="telefone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Telefone
            </label>
            <input
                type="text"
                name="telefone"
                id="telefone"
                value="{{ old('telefone', $estabelecimento->telefone_formatado) }}"
                placeholder="(11) 98765-4321"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('telefone')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                WhatsApp
            </label>
            <input
                type="text"
                name="whatsapp"
                id="whatsapp"
                value="{{ old('whatsapp', $estabelecimento->whatsapp) }}"
                placeholder="(11) 98765-4321"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('whatsapp')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            E-mail
        </label>
        <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email', $estabelecimento->email) }}"
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('email') border-red-500 @enderror"
        >
        @error('email')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="site" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Site
        </label>
        <input
            type="url"
            name="site"
            id="site"
            value="{{ old('site', $estabelecimento->site) }}"
            placeholder="https://www.exemplo.com.br"
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error('site') border-red-500 @enderror"
        >
        @error('site')
            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="instagram" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Instagram
            </label>
            <input
                type="text"
                name="instagram"
                id="instagram"
                value="{{ old('instagram', $estabelecimento->instagram) }}"
                placeholder="@usuario"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('instagram')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="facebook" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Facebook
            </label>
            <input
                type="text"
                name="facebook"
                id="facebook"
                value="{{ old('facebook', $estabelecimento->facebook) }}"
                placeholder="https://facebook.com/usuario"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
            >
            @error('facebook')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="texto_atendimento" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            Texto de Atendimento
        </label>
        <textarea
            name="texto_atendimento"
            id="texto_atendimento"
            rows="4"
            placeholder="Texto que será exibido no atendimento..."
            class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white"
        >{{ old('texto_atendimento', $estabelecimento->texto_atendimento) }}</textarea>
        @error('texto_atendimento')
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
