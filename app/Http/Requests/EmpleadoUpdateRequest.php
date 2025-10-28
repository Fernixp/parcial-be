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
        $empleado_id = $this->route('empleado');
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
                "unique:empleados,correo,$empleado_id",
            ],
            'salario' => [
                'sometimes',
                'required',
                'numeric',
            ],
        ];
    }
}
