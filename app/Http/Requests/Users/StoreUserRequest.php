<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'           => ['required', 'string', 'max:150'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', Password::min(8)->mixedCase()->numbers()],
            'rol_id'           => ['required', 'exists:roles,id'],
            'jefe_id'          => ['nullable', 'exists:users,id'],
            'activo'           => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique'   => 'El correo electrónico ya está registrado.',
            'rol_id.exists'  => 'El rol seleccionado no existe.',
            'jefe_id.exists' => 'El jefe seleccionado no existe.',
        ];
    }
}
