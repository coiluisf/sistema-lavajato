<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConfiguracaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'fuso_horario' => 'required|timezone',
            'formato_data' => 'required|in:dd/mm/aaaa,mm/dd/aaaa,aaaa-mm-dd',
            'formato_hora' => 'required|in:12h,24h',
            'exibir_segundos' => 'nullable|boolean',
            'itens_por_pagina' => 'required|integer|in:10,15,20,25,50',
            'tema_visual' => 'nullable|in:light,dark',
        ];
    }

    public function messages(): array
    {
        return [
            'fuso_horario.timezone' => 'Fuso horário inválido.',
            'itens_por_pagina.in' => 'Quantidade de itens deve ser 10, 15, 20, 25 ou 50.',
        ];
    }
}
