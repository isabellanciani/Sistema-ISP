<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $empleadoId = $this->route('empleado')->id;

        return [
            'identificacion' => [
                'required',
                'numeric',
                'digits_between:5,20',
                Rule::unique('empleados')->ignore($empleadoId)
            ],
            'nombre_completo' => ['required', 'string', 'max:150', 'regex:/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/'],
            'cargo' => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/'],
            'telefono' => ['required', 'numeric', 'digits_between:7,15'],
            'zona_cobertura' => ['required', 'string', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'identificacion.numeric' => 'La identificación debe contener solo números.',
            'identificacion.unique' => 'Esta identificación ya está registrada en otro empleado.',
            'nombre_completo.regex' => 'El nombre completo solo puede contener letras.',
            'cargo.regex' => 'El cargo solo puede contener letras y espacios.',
            'telefono.numeric' => 'El teléfono debe ser un valor numérico.',
        ];
    }
}
