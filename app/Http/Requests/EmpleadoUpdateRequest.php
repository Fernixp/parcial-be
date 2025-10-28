<?php

namespace App\Http\Requests;

class EmpleadoUpdateRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'nombre' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],
            'apellido' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],
            'correo' => [
                'sometimes',
                'email',
                'max:100',
            ],
            'salario' => [
                'sometimes',
                'required',
                'numeric',
            ],
        ];
    }
}
