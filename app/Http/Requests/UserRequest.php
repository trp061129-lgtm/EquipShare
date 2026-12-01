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

    public function rules(): array
    {
        $user = $this->route('user');
        $isUpdate = $user !== null;

        // Os formulários web pedem confirmação da password; a API não
        $confirmed = $this->is('api/*') ? [] : ['confirmed'];

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            // Na edição a password é opcional
            'password' => array_merge(
                [$isUpdate ? 'nullable' : 'required', 'string', 'min:8'],
                $confirmed
            ),
        ];

        // Ativar/desativar o 2FA (só na edição do próprio perfil)
        if ($isUpdate) {
            $rules['two_factor_enabled'] = ['sometimes', 'boolean'];
        }

        // O perfil só é escolhido quando o administrador cria uma conta na web
        if ($this->routeIs('users.store')) {
            $rules['role'] = ['required', Rule::in(['admin', 'manager'])];
        }

        return $rules;
    }
}
