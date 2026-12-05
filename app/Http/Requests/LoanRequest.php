<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->route('loan') !== null;

        // Na edição o formulário só envia a data prevista de entrega e o estado
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'user_id' => [$required, 'exists:users,id'],
            'serial_number' => [$required, 'string', 'exists:equipment,serial_number'],
            'borrowed_at' => [$required, 'date'],
            'expected_return_at' => $isUpdate
                ? ['required', 'date']
                : ['required', 'date', 'after:borrowed_at'],
            // 'returned' só através do registo de uma devolução
            'status' => [$isUpdate ? 'required' : 'nullable', Rule::in(['active', 'overdue'])],
        ];
    }
}
