<form action="{{ route('settings.update-horarios') }}" method="POST" class="space-y-6">
    @csrf

    <div class="space-y-4">
        @foreach ($horarios as $horario)
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-medium text-gray-900 dark:text-white">
                        {{ $horario->dia_nome }}
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="flex items-center">
                        <input
                            type="hidden"
                            name="horarios[{{ $loop->index }}][dia_semana]"
                            value="{{ $horario->dia_semana }}"
                        >
                        <label class="flex items-center cursor-pointer">
                            <input
                                type="checkbox"
                                name="horarios[{{ $loop->index }}][aberto]"
                                value="1"
                                @checked(old("horarios.{$loop->index}.aberto", $horario->aberto))
                                onchange="toggleHorarioFields({{ $loop->index }})"
                                class="w-5 h-5 text-blue-600 rounded dark:bg-gray-700"
                            >
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Aberto</span>
                        </label>
                    </div>

                    <div class="horario-field-{{ $loop->index }}" style="display: {{ old("horarios.{$loop->index}.aberto", $horario->aberto) ? 'block' : 'none' }}">
                        <label for="abre_as_{{ $loop->index }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Abre às
                        </label>
                        <input
                            type="time"
                            name="horarios[{{ $loop->index }}][abre_as]"
                            id="abre_as_{{ $loop->index }}"
                            value="{{ old("horarios.{$loop->index}.abre_as", $horario->abre_as?->format('H:i')) }}"
                            class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm @error("horarios.{$loop->index}.abre_as") border-red-500 @enderror"
                        >
                        @error("horarios.{$loop->index}.abre_as")
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="horario-field-{{ $loop->index }}" style="display: {{ old("horarios.{$loop->index}.aberto", $horario->aberto) ? 'block' : 'none' }}">
                        <label for="fecha_as_{{ $loop->index }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Fecha às
                        </label>
                        <input
                            type="time"
                            name="horarios[{{ $loop->index }}][fecha_as]"
                            id="fecha_as_{{ $loop->index }}"
                            value="{{ old("horarios.{$loop->index}.fecha_as", $horario->fecha_as?->format('H:i')) }}"
                            class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-sm @error("horarios.{$loop->index}.fecha_as") border-red-500 @enderror"
                        >
                        @error("horarios.{$loop->index}.fecha_as")
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="intervalo_inicio_{{ $loop->index }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Intervalo - Início
                        </label>
                        <input
                            type="time"
                            name="horarios[{{ $loop->index }}][intervalo_inicio]"
                            id="intervalo_inicio_{{ $loop->index }}"
                            value="{{ old("horarios.{$loop->index}.intervalo_inicio", $horario->intervalo_inicio?->format('H:i')) }}"
                            class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error("horarios.{$loop->index}.intervalo_inicio") border-red-500 @enderror"
                        >
                        @error("horarios.{$loop->index}.intervalo_inicio")
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="intervalo_fim_{{ $loop->index }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Intervalo - Fim
                        </label>
                        <input
                            type="time"
                            name="horarios[{{ $loop->index }}][intervalo_fim]"
                            id="intervalo_fim_{{ $loop->index }}"
                            value="{{ old("horarios.{$loop->index}.intervalo_fim", $horario->intervalo_fim?->format('H:i')) }}"
                            class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error("horarios.{$loop->index}.intervalo_fim") border-red-500 @enderror"
                        >
                        @error("horarios.{$loop->index}.intervalo_fim")
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="observacao_{{ $loop->index }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Observação
                    </label>
                    <textarea
                        name="horarios[{{ $loop->index }}][observacao]"
                        id="observacao_{{ $loop->index }}"
                        rows="2"
                        class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white @error("horarios.{$loop->index}.observacao") border-red-500 @enderror"
                    >{{ old("horarios.{$loop->index}.observacao", $horario->observacao) }}</textarea>
                    @error("horarios.{$loop->index}.observacao")
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        @endforeach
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

<script>
    function toggleHorarioFields(index) {
        const fields = document.querySelectorAll(`.horario-field-${index}`);
        const checkbox = document.querySelector(`input[name="horarios[${index}][aberto]"]`);
        fields.forEach(field => {
            field.style.display = checkbox.checked ? 'block' : 'none';
        });
    }
</script>
