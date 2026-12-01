<?php

namespace App\Http\Requests;

use App\Services\EquipmentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'serial_number' => ['required', 'string', 'exists:equipment,serial_number'],
            'requested_start_date' => ['required', 'date', 'after_or_equal:today'],
            'requested_end_date' => ['required', 'date', 'after:requested_start_date'],
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected', 'canceled'])],
            'notes' => ['nullable', 'string'],
            'user_id' => ['nullable', 'exists:users,id'],
        ];
    }

    /**
     * RF07: impede reservas em datas em que o equipamento já está ocupado.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                // Só verifica conflitos se os campos base forem válidos
                if ($validator->errors()->hasAny(['serial_number', 'requested_start_date', 'requested_end_date'])) {
                    return;
                }

                $conflict = app(EquipmentService::class)->findConflict(
                    $this->input('serial_number'),
                    $this->date('requested_start_date'),
                    $this->date('requested_end_date'),
                    $this->route('reservation')?->id
                );

                if ($conflict) {
                    $validator->errors()->add('requested_start_date', $conflict);
                }
            },
        ];
    }
}
