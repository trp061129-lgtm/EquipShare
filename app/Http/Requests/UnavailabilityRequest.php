<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnavailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->route('unavailability') !== null;

        return [
            // Na edição o equipamento não muda (o formulário não envia este campo)
            'serial_number' => [$isUpdate ? 'sometimes' : 'required', 'exists:equipment,serial_number'],
            'reason' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }
}
