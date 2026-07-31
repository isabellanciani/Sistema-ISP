<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketSoporteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'numero_ticket' => ['required', 'string', 'max:30', 'unique:tickets_soporte,numero_ticket', 'regex:/^[a-zA-Z0-9\-]+$/'],
            'descripcion_problema' => ['required', 'string', 'max:1000'],
            'fecha_reporte' => ['required', 'date'],
            'estado' => ['required', 'in:abierto,en_proceso,resuelto'],
        ];

        if ($this->user()->role !== 'cliente') {
            $rules['cliente_id'] = ['required', 'exists:clientes,id'];
            $rules['tecnico_id'] = ['required', 'exists:empleados,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'numero_ticket.unique' => 'Este número de ticket ya existe.',
            'numero_ticket.regex' => 'El número de ticket solo permite letras, números y guiones.',
            'cliente_id.exists' => 'El cliente seleccionado no es válido.',
            'tecnico_id.exists' => 'El técnico seleccionado no es válido.',
            'fecha_reporte.date' => 'La fecha de reporte no es válida.',
        ];
    }
}
