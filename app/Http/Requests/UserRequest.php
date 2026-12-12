<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // O email é guardado em minúsculas, como o do Auth0
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    public function rules(): array
    {
        $user = $this->route('user');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
        ];

        // Só os administradores escolhem perfis (obrigatório ao criar na web; opcional na API e na edição)
        if ($this->user()?->isAdmin()) {
            $rules['role'] = [
                $this->routeIs('users.store') ? 'required' : 'sometimes',
                Rule::in(['admin', 'manager', 'user']),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Escolha o perfil da conta.',
            'role.in' => 'O perfil tem de ser Administrador, Gestor/Técnico ou Utilizador.',
        ];
    }
}
