<div class="space-y-8">
    <!-- Logo Section -->
    <form action="{{ route('settings.update-aparencia') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Logo</h3>

            @if ($estabelecimento->logo_path)
                <div class="mb-4">
                    <img
                        src="{{ asset('storage/' . $estabelecimento->logo_path) }}"
                        alt="Logo"
                        class="h-32 w-auto object-contain border border-gray-200 dark:border-gray-700 rounded-lg p-2"
                    >
                    <button
                        type="button"
                        onclick="if(confirm('Deseja remover o logo?')) { document.getElementById('delete-logo-form').submit(); }"
                        class="mt-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm"
                    >
                        Remover Logo
                    </button>
                </div>
            @endif

            <div>
                <label for="logo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Fazer Upload de Logo
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20m-4-8l-3.172-3.172a4 4 0 00-5.656 0L28 12M20 24a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                            <label for="logo" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500">
                                <span>Clique aqui</span>
                                <input id="logo" name="logo" type="file" class="sr-only" accept="image/png,image/jpeg,image/webp">
                            </label>
                            <p class="pl-1">ou arraste a imagem</p>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG ou WebP até 2MB</p>
                    </div>
                </div>
                @error('logo')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="exibir_nome_com_logo" class="flex items-center cursor-pointer">
                <input
                    type="checkbox"
                    name="exibir_nome_com_logo"
                    value="1"
                    @checked(old('exibir_nome_com_logo', $estabelecimento->exibir_nome_com_logo))
                    class="w-5 h-5 text-blue-600 rounded dark:bg-gray-700"
                >
                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Exibir nome junto com logo</span>
            </label>
            @error('exibir_nome_com_logo')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium"
        >
            Salvar Logo
        </button>
    </form>

    <hr class="border-gray-200 dark:border-gray-700">

    <!-- Favicon Section -->
    <form action="{{ route('settings.update-aparencia') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Favicon</h3>

            @if ($estabelecimento->favicon_path)
                <div class="mb-4">
                    <img
                        src="{{ asset('storage/' . $estabelecimento->favicon_path) }}"
                        alt="Favicon"
                        class="h-16 w-16 object-contain border border-gray-200 dark:border-gray-700 rounded-lg p-2"
                    >
                    <button
                        type="button"
                        onclick="if(confirm('Deseja remover o favicon?')) { document.getElementById('delete-favicon-form').submit(); }"
                        class="mt-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm"
                    >
                        Remover Favicon
                    </button>
                </div>
            @endif

            <div>
                <label for="favicon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Fazer Upload de Favicon
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20m-4-8l-3.172-3.172a4 4 0 00-5.656 0L28 12M20 24a4 4 0 11-8 0 4 4 0 018 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                            <label for="favicon" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500">
                                <span>Clique aqui</span>
                                <input id="favicon" name="favicon" type="file" class="sr-only" accept="image/png,image/jpeg,image/webp">
                            </label>
                            <p class="pl-1">ou arraste a imagem</p>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG ou WebP até 512KB</p>
                    </div>
                </div>
                @error('favicon')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button
            type="submit"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium"
        >
            Salvar Favicon
        </button>
    </form>

    <hr class="border-gray-200 dark:border-gray-700">

    <!-- Colors Section -->
    <form action="{{ route('settings.update-aparencia') }}" method="POST" class="space-y-6">
        @csrf
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Cores</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label for="cor_primaria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Cor Primária
                </label>
                <div class="flex gap-2">
                    <input
                        type="color"
                        name="cor_primaria"
                        id="cor_primaria"
                        value="{{ old('cor_primaria', $estabelecimento->cor_primaria ?? '#3b82f6') }}"
                        class="w-16 h-10 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer"
                    >
                    <input
                        type="text"
                        value="{{ old('cor_primaria', $estabelecimento->cor_primaria ?? '#3b82f6') }}"
                        class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm"
                        readonly
                    >
                </div>
                @error('cor_primaria')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cor_secundaria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Cor Secundária
                </label>
                <div class="flex gap-2">
                    <input
                        type="color"
                        name="cor_secundaria"
                        id="cor_secundaria"
                        value="{{ old('cor_secundaria', $estabelecimento->cor_secundaria ?? '#10b981') }}"
                        class="w-16 h-10 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer"
                    >
                    <input
                        type="text"
                        value="{{ old('cor_secundaria', $estabelecimento->cor_secundaria ?? '#10b981') }}"
                        class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm"
                        readonly
                    >
                </div>
                @error('cor_secundaria')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="cor_destaque" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Cor de Destaque
                </label>
                <div class="flex gap-2">
                    <input
                        type="color"
                        name="cor_destaque"
                        id="cor_destaque"
                        value="{{ old('cor_destaque', $estabelecimento->cor_destaque ?? '#f59e0b') }}"
                        class="w-16 h-10 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer"
                    >
                    <input
                        type="text"
                        value="{{ old('cor_destaque', $estabelecimento->cor_destaque ?? '#f59e0b') }}"
                        class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm"
                        readonly
                    >
                </div>
                @error('cor_destaque')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button
            type="submit"
            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium"
        >
            Salvar Cores
        </button>
    </form>
</div>

<!-- Delete Forms (hidden) -->
<form id="delete-logo-form" action="{{ route('settings.delete-logo') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

<form id="delete-favicon-form" action="{{ route('settings.delete-favicon') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
