<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class AppointmentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $dados = [];

        foreach (['data_agendamento', 'previsao_entrega'] as $campo) {
            $valor = $this->input($campo);

            if (is_string($valor) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $valor)) {
                $data = \DateTime::createFromFormat('!d/m/Y', $valor);

                if ($data && $data->format('d/m/Y') === $valor) {
                    $dados[$campo] = $data->format('Y-m-d');
                }
            }
        }

        if (!empty($dados)) {
            $this->merge($dados);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'owner_id' => ['required', 'exists:owners,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'data_agendamento' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fim' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'box' => ['required', 'string', 'max:50'],
            'previsao_entrega' => ['nullable', 'date', 'after_or_equal:data_agendamento'],
            'status' => [
                'required',
                Rule::in(['pendente', 'confirmado', 'concluido', 'cancelado'])
            ],
            'observacoes' => ['nullable', 'string', 'max:1000'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.item_catalogo_id' => ['required', 'exists:itens_catalogo,id'],
            'itens.*.quantidade' => ['required', 'integer', 'min:1'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $vehicle = DB::table('vehicles')
                ->where('id', $this->vehicle_id)
                ->where('owner_id', $this->owner_id)
                ->exists();

            if (!$vehicle) {
                $validator->errors()->add(
                    'vehicle_id',
                    'O veículo não pertence ao proprietário selecionado.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'data_agendamento.after_or_equal' => 'A data não pode ser anterior a hoje.',
            'hora_fim.after' => 'O horário final deve ser depois do horário inicial.',
            'itens.required' => 'Adicione pelo menos um produto ou serviço.',
            'itens.*.quantidade.min' => 'A quantidade deve ser maior que zero.',
        ];
    }
}
