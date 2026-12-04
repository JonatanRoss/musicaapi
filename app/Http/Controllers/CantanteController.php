<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CantanteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cantantes = Cantante::with('canciones')
            ->withCount('canciones')
            ->when($request->filled('activo'), fn ($q) => $q->where('activo', $request->boolean('activo')))
            ->orderBy('nombre_artistico')
            ->get();

        return response()->json(['data' => $cantantes]);
    }

    public function show(int $id): JsonResponse
    {
        $cantante = Cantante::with('canciones')->find($id);

        if (! $cantante) {
            return $this->noEncontrado();
        }

        return response()->json(['data' => $cantante]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre_artistico' => ['required', 'string', 'max:255', 'unique:cantantes,nombre_artistico'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $cantante = Cantante::create($datos);

        return response()->json([
            'mensaje' => 'Cantante creado correctamente.',
            'data' => $cantante->fresh(),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return $this->noEncontrado();
        }

        $requerido = $request->isMethod('put') ? 'required' : 'sometimes';

        $datos = $request->validate([
            'nombre_artistico' => [$requerido, 'string', 'max:255',
                Rule::unique('cantantes', 'nombre_artistico')->ignore($cantante->id)],
            'fecha_nacimiento' => [$requerido, 'date', 'before:today'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $cantante->update($datos);

        return response()->json([
            'mensaje' => 'Cantante actualizado correctamente.',
            'data' => $cantante->fresh(),
        ]);
    }

    public function cambiarEstado(Request $request, int $id): JsonResponse
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return $this->noEncontrado();
        }

        $datos = $request->validate(['activo' => ['required', 'boolean']]);

        $cantante->update($datos);

        return response()->json([
            'mensaje' => $cantante->activo ? 'Cantante activado.' : 'Cantante desactivado.',
            'data' => $cantante,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $cantante = Cantante::withCount('canciones')->find($id);

        if (! $cantante) {
            return $this->noEncontrado();
        }

        if ($cantante->canciones_count > 0) {
            return response()->json([
                'mensaje' => 'No se puede eliminar: el cantante tiene canciones registradas. Elimínalas o reasígnalas primero.',
            ], 409);
        }

        $cantante->delete();

        return response()->json(['mensaje' => 'Cantante eliminado correctamente.']);
    }

    public function canciones(int $id): JsonResponse
    {
        $cantante = Cantante::find($id);

        if (! $cantante) {
            return $this->noEncontrado();
        }

        return response()->json([
            'cantante' => $cantante->nombre_artistico,
            'data' => $cantante->canciones()->orderBy('nombre')->get(),
        ]);
    }

    private function noEncontrado(): JsonResponse
    {
        return response()->json(['mensaje' => 'Cantante no encontrado.'], 404);
    }
}
