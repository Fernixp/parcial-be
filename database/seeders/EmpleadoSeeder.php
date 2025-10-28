<?php

namespace Database\Seeders;

use App\Models\Empleado;
use Illuminate\Database\Seeder;

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        $empleados = [
            [
                'nombre' => 'Carlos',
                'apellido' => 'Gutiérrez',
                'correo' => 'carlos.gutierrez@example.com',
                'salario' => 4800.00,
            ],
            [
                'nombre' => 'María',
                'apellido' => 'Fernández',
                'correo' => 'maria.fernandez@example.com',
                'salario' => 4200.00,
            ],
            [
                'nombre' => 'Jorge',
                'apellido' => 'Rojas',
                'correo' => 'jorge.rojas@example.com',
                'salario' => 5200.00,
            ],
            [
                'nombre' => 'Ana',
                'apellido' => 'Mendoza',
                'correo' => 'ana.mendoza@example.com',
                'salario' => 3900.00,
            ],
            [
                'nombre' => 'Luis',
                'apellido' => 'Quispe',
                'correo' => 'luis.quispe@example.com',
                'salario' => 3100.00,
            ],
            [
                'nombre' => 'Gabriela',
                'apellido' => 'Flores',
                'correo' => 'gabriela.flores@example.com',
                'salario' => 4600.00,
            ],
            [
                'nombre' => 'Ricardo',
                'apellido' => 'Vargas',
                'correo' => 'ricardo.vargas@example.com',
                'salario' => 5400.00,
            ],
            [
                'nombre' => 'Paola',
                'apellido' => 'Zeballos',
                'correo' => 'paola.zeballos@example.com',
                'salario' => 4000.00,
            ],
            [
                'nombre' => 'David',
                'apellido' => 'Arancibia',
                'correo' => 'david.arancibia@example.com',
                'salario' => 3500.00,
            ],
            [
                'nombre' => 'Verónica',
                'apellido' => 'Condori',
                'correo' => 'veronica.condori@example.com',
                'salario' => 3700.00,
            ],
        ];

        foreach ($empleados as $empleado) {
            Empleado::create($empleado);
        }
    }
}
