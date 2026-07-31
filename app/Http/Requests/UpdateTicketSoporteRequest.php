<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketSoporteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ticketId = $this->route('tickets_soporte')->id;

        return [
            'numero_ticket' => [
                'required',
                'string',
                'max:30',
                'regex:/^[a-zA-Z0-9\-]+$/',
                Rule::unique('tickets_soporte')->ignore($ticketId)
            ],
            'cliente_id' => ['required', 'exists:clientes,id'],
            'descripcion_problema' => ['required', 'string', 'max:1000'],
            'tecnico_id' => ['required', 'exists:empleados,id'],
            'fecha_reporte' => ['required', 'date'],
            'estado' => ['required', 'in:abierto,en_proceso,resuelto'],
        ];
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
