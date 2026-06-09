<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')->id;

        return [
            'nombre'           => ['sometimes', 'string', 'max:150'],
            'apellido_paterno' => ['sometimes', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'email'            => ['sometimes', 'email', "unique:users,email,{$userId}"],
            'password'         => ['sometimes', Password::min(8)->mixedCase()->numbers()],
            'rol_id'           => ['sometimes', 'exists:roles,id'],
            'jefe_id'          => ['nullable', 'exists:users,id'],
            'activo'           => ['sometimes', 'boolean'],
        ];
    }
}
