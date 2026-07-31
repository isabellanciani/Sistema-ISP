<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clienteId = $this->route('cliente')->id;

        return [
            'documento_identidad' => [
                'required',
                'numeric',
                'digits_between:5,20',
                Rule::unique('clientes')->ignore($clienteId)
            ],
            'nombres' => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/'],
            'apellidos' => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+$/'],
            'direccion' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'numeric', 'digits_between:7,15'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('clientes')->ignore($clienteId)
            ],
            'estado' => ['required', 'in:activo,inactivo'],
            'plan_id' => ['required', 'exists:planes_servicio,id'],
            'servicios' => ['nullable', 'array'],
            'servicios.*' => ['exists:servicios_adicionales,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'documento_identidad.numeric' => 'El documento de identidad debe contener solo números.',
            'documento_identidad.digits_between' => 'El documento debe tener entre 5 y 20 dígitos.',
            'documento_identidad.unique' => 'Este documento ya se encuentra registrado por otro cliente.',
            'nombres.regex' => 'El nombre solo puede contener letras y espacios.',
            'apellidos.regex' => 'Los apellidos solo pueden contener letras y espacios.',
            'telefono.numeric' => 'El número de teléfono debe contener solo dígitos.',
            'telefono.digits_between' => 'El teléfono debe tener entre 7 y 15 dígitos.',
            'email.email' => 'Por favor, ingrese una dirección de correo electrónico válida.',
            'email.unique' => 'Este correo electrónico ya está en uso por otro cliente.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'plan_id.required' => 'Debe seleccionar un plan para el cliente.',
        ];
    }
}
