<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApiTokenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Dê um nome ao token (por exemplo, «Postman» ou «Portátil»).',
            'name.max' => 'O nome do token não pode ter mais de 60 caracteres.',
        ];
    }
}
