<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRecibosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'nome_exibido' => 'nullable|string|max:255',
            'exibir_documento' => 'nullable|boolean',
            'exibir_telefone' => 'nullable|boolean',
            'exibir_endereco' => 'nullable|boolean',
            'exibir_logo' => 'nullable|boolean',
            'mensagem_agradecimento' => 'nullable|string|max:500',
            'texto_rodape' => 'nullable|string|max:500',
            'termos_observacoes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'nome_exibido.max' => 'Nome exibido não pode ter mais de 255 caracteres.',
        ];
    }
}
