<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemCatalogoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'tipo' => 'required|in:produto,servico',
            'categoria' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0.01',
            'status' => 'sometimes|boolean',
            'duracao_minutos' => 'nullable|integer|min:1|required_if:tipo,servico',
            'estoque' => 'nullable|integer|min:0|required_if:tipo,produto',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome do item.',
            'tipo.required' => 'Selecione o tipo do item.',
            'tipo.in' => 'O tipo deve ser produto ou serviço.',
            'categoria.required' => 'Informe a categoria.',
            'preco.required' => 'Informe o preço.',
            'preco.min' => 'O preço deve ser maior que zero.',
            'estoque.required_if' => 'Informe a quantidade em estoque.',
            'duracao_minutos.required_if' => 'Informe a duração do serviço.',
        ];
    }
}
