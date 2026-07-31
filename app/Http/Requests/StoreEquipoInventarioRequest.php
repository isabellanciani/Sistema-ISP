<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEquipoInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo_mac' => ['required', 'string', 'unique:equipos_inventario,codigo_mac', 'regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/'],
            'marca' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\.\-]+$/'],
            'modelo' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\.\-]+$/'],
            'estado' => ['required', 'in:asignado,disponible'],
            'cliente_id' => ['nullable', 'required_if:estado,asignado', 'exists:clientes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo_mac.unique' => 'Esta dirección MAC ya está registrada en el sistema.',
            'codigo_mac.regex' => 'El formato de la dirección MAC no es válido (ej. AA:BB:CC:11:22:33).',
            'marca.regex' => 'La marca contiene caracteres no permitidos.',
            'modelo.regex' => 'El modelo contiene caracteres no permitidos.',
            'cliente_id.required_if' => 'Si el equipo está asignado, debe seleccionar un cliente.',
            'cliente_id.exists' => 'El cliente seleccionado no es válido.',
        ];
    }
}
