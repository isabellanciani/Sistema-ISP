<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'identificacion' => ['required', 'numeric', 'digits_between:5,20', 'unique:empleados,identificacion'],
            'nombre_completo' => ['required', 'string', 'max:150', 'regex:/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/'],
            'cargo' => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/'],
            'telefono' => ['required', 'numeric', 'digits_between:7,15'],
            'zona_cobertura' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:usuarios,email'],
            'password' => ['required', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'identificacion.numeric' => 'La identificación debe contener solo números.',
            'identificacion.unique' => 'Esta identificación ya está registrada.',
            'nombre_completo.regex' => 'El nombre completo solo puede contener letras.',
            'cargo.regex' => 'El cargo solo puede contener letras y espacios.',
            'telefono.numeric' => 'El teléfono debe ser un valor numérico.',
            'email.required' => 'El correo electrónico es obligatorio para el acceso.',
            'email.unique' => 'Este correo ya está registrado en el sistema.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ];
    }
}
