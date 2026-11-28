<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DevolutionRequest extends FormRequest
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
        $isUpdate = $this->route('devolution') !== null;
        
        return [
            'loan_id' => ['required', 'exists:loans,id'],
            'returned_at' => ['nullable', 'date'],
            'condition_on_return' => ['required', 'string'],
            'observations' => ['nullable', 'string'],
            'received_by_user_id' => ['nullable', 'exists:users,id'],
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
        // Add custom validation logic here if needed
    }
}