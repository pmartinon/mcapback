<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\Hierarchy\HierarchyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HierarchyController extends Controller
{
    public function __construct(private HierarchyService $hierarchy) {}

    public function index(): JsonResponse
    {
        // Árbol completo desde los nodos raíz (sin jefe)
        $roots = User::with('rol')
            ->whereNull('jefe_id')
            ->where('activo', true)
            ->get();

        $tree = $roots->map(fn($root) => [
            'user'     => new UserResource($root),
            'children' => $this->hierarchy->getSubtree($root->id),
        ]);

        return response()->json(['data' => $tree]);
    }

    public function mine(Request $request): JsonResponse
    {
        $user = $request->user();
        $subtree = $this->hierarchy->getSubtree($user->id);

        return response()->json(['data' => $subtree]);
    }

    public function assign(Request $request): JsonResponse
    {
        $request->validate([
            'superior_id'   => ['required', 'exists:users,id'],
            'subordinado_id' => ['required', 'exists:users,id', 'different:superior_id'],
        ]);

        $subordinado = User::findOrFail($request->subordinado_id);
        $subordinado->update(['jefe_id' => $request->superior_id]);
        $this->hierarchy->moveNode($subordinado, $request->superior_id);

        return response()->json(['message' => 'Relación jerárquica asignada correctamente.']);
    }

    public function unassign(Request $request): JsonResponse
    {
        $request->validate([
            'subordinado_id' => ['required', 'exists:users,id'],
        ]);

        $subordinado = User::findOrFail($request->subordinado_id);
        $this->hierarchy->moveNode($subordinado, null);
        $subordinado->update(['jefe_id' => null]);

        return response()->json(['message' => 'Relación jerárquica removida correctamente.']);
    }

    public function subordinates(User $user): JsonResponse
    {
        $subordinados = User::with('rol')
            ->where('jefe_id', $user->id)
            ->where('activo', true)
            ->orderBy('apellido_paterno')
            ->get();

        return response()->json(['data' => UserResource::collection($subordinados)]);
    }
}
