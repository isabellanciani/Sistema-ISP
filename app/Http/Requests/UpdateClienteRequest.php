<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $cliente = $this->route('cliente');

        return [
            'documento_identidad' => [
                'required',
                'string',
                'max:20',
                Rule::unique('clientes', 'documento_identidad')->ignore($cliente?->id),
            ],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'direccion' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('clientes', 'email')->ignore($cliente?->id),
            ],
            'estado' => ['required', 'in:activo,inactivo'],
        ];
    }
}
