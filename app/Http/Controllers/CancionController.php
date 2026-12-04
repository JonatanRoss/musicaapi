<?php

namespace App\Http\Controllers;

use App\Models\Cancion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CancionController extends Controller
{
    public function index(): JsonResponse
    {
        $canciones = Cancion::with('cantante')->orderBy('nombre')->get();

        return response()->json(['data' => $canciones]);
    }

    public function show(int $id): JsonResponse
    {
        $cancion = Cancion::with('cantante')->find($id);

        if (! $cancion) {
            return $this->noEncontrada();
        }

        return response()->json(['data' => $cancion]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:canciones,nombre'],
            'cantante_id' => ['required', 'integer', 'exists:cantantes,id'],
            'duracion' => ['required', 'integer', 'min:1'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $cancion = Cancion::create($datos);

        return response()->json([
            'mensaje' => 'Canción creada correctamente.',
            'data' => $cancion->fresh('cantante'),
        ], 201);
    }

    // PUT exige todos los campos, PATCH solo los que se quieran cambiar
    public function update(Request $request, int $id): JsonResponse
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return $this->noEncontrada();
        }

        $requerido = $request->isMethod('put') ? 'required' : 'sometimes';

        $datos = $request->validate([
            'nombre' => [$requerido, 'string', 'max:255', Rule::unique('canciones', 'nombre')->ignore($cancion->id)],
            'cantante_id' => [$requerido, 'integer', 'exists:cantantes,id'],
            'duracion' => [$requerido, 'integer', 'min:1'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $cancion->update($datos);

        return response()->json([
            'mensaje' => 'Canción actualizada correctamente.',
            'data' => $cancion->fresh('cantante'),
        ]);
    }

    public function cambiarEstado(Request $request, int $id): JsonResponse
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return $this->noEncontrada();
        }

        $datos = $request->validate(['activo' => ['required', 'boolean']]);

        $cancion->update($datos);

        return response()->json([
            'mensaje' => $cancion->activo ? 'Canción activada.' : 'Canción desactivada.',
            'data' => $cancion->fresh('cantante'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $cancion = Cancion::find($id);

        if (! $cancion) {
            return $this->noEncontrada();
        }

        $cancion->delete();

        return response()->json(['mensaje' => 'Canción eliminada correctamente.']);
    }

    public function porDuracion(string $orden): JsonResponse
    {
        $canciones = Cancion::with('cantante')->orderBy('duracion', $orden)->get();

        return response()->json([
            'orden' => $orden,
            'data' => $canciones,
        ]);
    }

    private function noEncontrada(): JsonResponse
    {
        return response()->json(['mensaje' => 'Canción no encontrada.'], 404);
    }
}
