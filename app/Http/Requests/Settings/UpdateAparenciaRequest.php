<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAparenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:512',
            'cor_primaria' => 'nullable|string|max:7|regex:/^#[A-Fa-f0-9]{6}$/',
            'cor_secundaria' => 'nullable|string|max:7|regex:/^#[A-Fa-f0-9]{6}$/',
            'cor_destaque' => 'nullable|string|max:7|regex:/^#[A-Fa-f0-9]{6}$/',
            'exibir_nome_com_logo' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'logo.image' => 'Logo deve ser uma imagem.',
            'logo.mimes' => 'Logo deve ser PNG, JPG ou WebP.',
            'logo.max' => 'Logo não pode ter mais de 2MB.',
            'favicon.image' => 'Favicon deve ser uma imagem.',
            'favicon.max' => 'Favicon não pode ter mais de 512KB.',
            'cor_primaria.regex' => 'Cor primária deve ser um hexadecimal válido (#XXXXXX).',
            'cor_secundaria.regex' => 'Cor secundária deve ser um hexadecimal válido.',
            'cor_destaque.regex' => 'Cor de destaque deve ser um hexadecimal válido.',
        ];
    }
}
