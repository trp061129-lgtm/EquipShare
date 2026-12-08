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
            // Obrigatório e único ao criar; depois não pode mudar, porque as reservas,
            // os empréstimos e as indisponibilidades estão ligados por ele
            'serial_number' => $equipment
                ? ['sometimes', Rule::in([$equipment->serial_number])]
                : ['required', 'string', 'max:255', Rule::unique('equipment', 'serial_number')],
            'category' => ['nullable', 'string', 'max:255'],
            // 'borrowed' e 'maintenance' são calculados a partir dos empréstimos e indisponibilidades
            'status' => ['required', Rule::in(['available', 'unavailable'])],
            // Fotografia opcional: JPG, PNG ou WebP até 2 MB (SVG não é aceite)
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // Na edição: apagar a imagem atual sem pôr outra
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'serial_number.in' => 'O número de série não pode ser alterado depois de criado.',
            'image.image' => 'O ficheiro tem de ser uma imagem.',
            'image.mimes' => 'A imagem tem de estar em JPG, PNG ou WebP.',
            'image.max' => 'A imagem não pode ter mais de 2 MB.',
        ];
    }
}
