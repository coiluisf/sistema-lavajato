<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHorariosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'horarios' => 'required|array',
            'horarios.*.dia_semana' => 'required|integer|min:0|max:6',
            'horarios.*.aberto' => 'required|boolean',
            'horarios.*.abre_as' => 'nullable|date_format:H:i|required_if:horarios.*.aberto,true',
            'horarios.*.fecha_as' => 'nullable|date_format:H:i|required_if:horarios.*.aberto,true',
            'horarios.*.intervalo_inicio' => 'nullable|date_format:H:i',
            'horarios.*.intervalo_fim' => 'nullable|date_format:H:i',
            'horarios.*.observacao' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'horarios.required' => 'Horários são obrigatórios.',
            'horarios.*.abre_as.required_if' => 'Horário de abertura é obrigatório.',
            'horarios.*.fecha_as.required_if' => 'Horário de fechamento é obrigatório.',
        ];
    }
}
