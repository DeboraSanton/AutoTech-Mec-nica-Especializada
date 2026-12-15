<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'plate' => strtoupper(trim($this->plate ?? '')),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vehicle = $this->route('vehicle');

        return [
            'owner_id' => [
                'required',
                'exists:owners,id',
            ],

            'plate' => [
                'required',
                'string',
                'max:7',
                'regex:/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/',
                Rule::unique('vehicles', 'plate')->ignore($vehicle),
            ],

            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'between:1900,' . (date('Y') + 1)],
            'mileage' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'owner_id.required' => 'Selecione o proprietário.',
            'owner_id.exists' => 'O proprietário selecionado não existe.',
            'plate.required' => 'A placa é obrigatória.',
            'plate.unique' => 'Essa placa já está cadastrada.',
            'plate.regex' => 'Informe uma placa válida no formato antigo ou Mercosul.',
            'brand.required' => 'A marca é obrigatória.',
            'model.required' => 'O modelo é obrigatório.',
            'year.required' => 'O ano é obrigatório.',
            'year.between' => 'Informe um ano válido.',
            'mileage.required' => 'A quilometragem é obrigatória.',
            'mileage.min' => 'A quilometragem não pode ser negativa.',
        ];
    }
}