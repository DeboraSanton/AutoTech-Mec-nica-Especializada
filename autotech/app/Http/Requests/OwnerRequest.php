<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OwnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $owner = $this->route('owner');

        return [
            'name' => ['required', 'string', 'max:255'],
            'cpf' => [
                'required',
                'string',
                'regex:/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/',
                Rule::unique('owners', 'cpf')->ignore($owner),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O nome do proprietário é obrigatório.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.regex' => 'Informe um CPF válido no formato 000.000.000-00 ou somente números.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'phone.required' => 'O telefone é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
        ];
    }
}
