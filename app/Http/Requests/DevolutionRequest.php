<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DevolutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->route('devolution') !== null;

        // Na edição o formulário só envia a condição e as observações
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'loan_id' => [$required, 'exists:loans,id'],
            'returned_at' => [$required, 'date'],
            'condition_on_return' => ['required', Rule::in(['good', 'damaged', 'maintenance'])],
            'observations' => ['nullable', 'string'],
            'received_by_user_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
