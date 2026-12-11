<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OwnerRequest extends FormRequest
{
    // Verifica se o usuário pode enviar os dados.
    public function authorize(): bool
    {
        return true;
    }

    // Regras para validar os dados do proprietário.
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'cpf' => [
            'required',
            'string',
            'size:14',
        \Illuminate\Validation\Rule::unique('owners', 'cpf')->ignore($this->route('owner')),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
        ];
    }

    // Mensagens que aparecem quando algum dado está incorreto.
    public function messages(): array
    {
        return [
            'name.required' => 'O nome do proprietário é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.size' => 'O CPF deve ter 14 caracteres.',
            'phone.required' => 'O telefone é obrigatório.',
            'email.email' => 'Informe um endereço de e-mail válido.',
        ];
    }
}