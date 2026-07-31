<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $planId = $this->route('planes_servicio')->id;

        return [
            'nombre_plan' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9\s\-\.\+]+$/',
                Rule::unique('planes_servicio')->ignore($planId)
            ],
            'velocidad_mbps' => ['required', 'integer', 'min:1', 'max:10000'],
            'precio_mensual' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_plan.unique' => 'Ya existe otro plan con este nombre.',
            'nombre_plan.regex' => 'El nombre del plan contiene caracteres no permitidos.',
            'velocidad_mbps.integer' => 'La velocidad debe ser un número entero.',
            'velocidad_mbps.min' => 'La velocidad mínima permitida es 1 Mbps.',
            'precio_mensual.numeric' => 'El precio debe ser un valor numérico.',
            'precio_mensual.min' => 'El precio no puede ser negativo.',
        ];
    }
}
