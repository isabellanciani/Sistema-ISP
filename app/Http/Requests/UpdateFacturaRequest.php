<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $facturaId = $this->route('facturacion')->id;

        return [
            'numero_factura' => [
                'required',
                'string',
                'max:30',
                'regex:/^[a-zA-Z0-9\-]+$/',
                Rule::unique('facturas')->ignore($facturaId)
            ],
            'cliente_id' => ['required', 'exists:clientes,id'],
            'plan_id' => ['required', 'exists:planes_servicio,id'],
            'monto' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'fecha_emision' => ['required', 'date'],
            'fecha_vencimiento' => ['required', 'date', 'after_or_equal:fecha_emision'],
            'estado' => ['required', 'in:pagado,pendiente'],
        ];
    }

    public function messages(): array
    {
        return [
            'numero_factura.unique' => 'Este número de factura ya existe.',
            'numero_factura.regex' => 'El número de factura solo permite letras, números y guiones.',
            'cliente_id.exists' => 'El cliente seleccionado no es válido.',
            'plan_id.exists' => 'El plan seleccionado no es válido.',
            'monto.numeric' => 'El monto debe ser un valor numérico.',
            'fecha_vencimiento.after_or_equal' => 'La fecha de vencimiento debe ser igual o posterior a la de emisión.',
        ];
    }
}
