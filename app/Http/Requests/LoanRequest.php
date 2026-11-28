<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isUpdate = $this->route('loan') !== null;
        
        return [
            'serial_number' => ['required', 'string'],
            'borrowed_at' => ['nullable', 'date'],
            'expected_return_at' => ['required', 'date'],
            'status' => ['nullable', 'string'],
            'user_id' => ['nullable', 'exists:users,id'],
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return \Illuminate\Validation\Validator
     */
    public function withValidator($validator)
    {
        if ($isUpdate && !in_array($this->status, ['active', 'returned'])) {
            $validator->errors()->add('status', 'Status must be "active" or "returned".');
        }
    }
}