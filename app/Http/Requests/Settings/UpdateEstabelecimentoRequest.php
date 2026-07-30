<?php

namespace App\Http\Requests\Settings;

use App\Support\Validators;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEstabelecimentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'nome_fantasia' => 'required|string|max:255',
            'razao_social' => 'nullable|string|max:255',
            'tipo_documento' => 'nullable|in:cpf,cnpj',
            'documento' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $tipo = $this->input('tipo_documento');
                        if ($tipo === 'cpf' && ! Validators::isValidCPF($value)) {
                            $fail('CPF inválido.');
                        } elseif ($tipo === 'cnpj' && ! Validators::isValidCNPJ($value)) {
                            $fail('CNPJ inválido.');
                        }
                    }
                },
            ],
            'inscricao_estadual' => 'nullable|string|max:20',
            'inscricao_municipal' => 'nullable|string|max:20',
            'responsavel' => 'nullable|string|max:255',
            'inicio_atividades' => 'nullable|date',
            'descricao' => 'nullable|string',

            'cep' => 'nullable|string|max:10',
            'logradouro' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:20',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:100',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|size:2',
            'referencia' => 'nullable|string',

            'telefone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'site' => 'nullable|url|max:255',
            'instagram' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'texto_atendimento' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nome_fantasia.required' => 'Nome fantasia é obrigatório.',
            'email.email' => 'E-mail deve ser válido.',
            'site.url' => 'Site deve ser uma URL válida.',
            'estado.size' => 'Estado deve ter 2 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->documento) {
            $this->merge([
                'documento' => Validators::normalizarDocumento($this->documento, $this->tipo_documento),
            ]);
        }

        if ($this->cep) {
            $this->merge(['cep' => Validators::normalizarCEP($this->cep)]);
        }

        if ($this->telefone) {
            $this->merge(['telefone' => Validators::normalizarTelefone($this->telefone)]);
        }

        if ($this->whatsapp) {
            $this->merge(['whatsapp' => Validators::normalizarTelefone($this->whatsapp)]);
        }
    }
}
