<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmpleadoStoreRequest;
use App\Http\Requests\EmpleadoUpdateRequest;
use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        $data = Empleado::orderBy('id', 'desc')->get();
        return response()->json($data);
    }

    public function store(EmpleadoStoreRequest $empleado)
    {
        $empleado = Empleado::create($empleado->all());
        return response()->json($empleado);
    }

    public function show(string $id)
    {
        $empleado = Empleado::find($id);
        if ($empleado) {
            return response()->json($empleado);
        } else {
            return response()->json([
                'data' => [],
                'message' => 'No se encontró ningun registro',
            ]);
        }
    }

    public function update(EmpleadoUpdateRequest $request, string $id)
    {
        try {
            // Buscar el modelo o lanzar 404 si no existe
            $empleado = Empleado::find($id);
    
            if(!$empleado){
                return response()->json([
                    'data' => [],
                    'message' => 'No se encontro el registro',
                ]);
            }
            // Actualizar con datos validados
            $empleado->update($request->all());
    
            return response()->json([
                'data' => $empleado,
                'message' => 'Registro actualizado correctamente',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al actualizar el registro',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        $empleado = Empleado::find($id);
        if ($empleado) {
            $empleado->delete();
            return response()->json([
                'data' => [],
                'message' => 'Registro eliminado correctamente',
            ]);
        } else {
            return response()->json([
                'data' => [],
                'message' => 'No se encontró ningun registro',
            ]);
        }
    }
}
