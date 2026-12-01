<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $equipment = $this->route('equipment');

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            // A coluna serial_number é obrigatória e única na base de dados
            'serial_number' => [
                'required', 'string', 'max:255',
                Rule::unique('equipment', 'serial_number')->ignore($equipment?->id),
            ],
            'category' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string'],
        ];
    }
}
