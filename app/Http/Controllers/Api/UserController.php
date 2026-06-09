<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\Hierarchy\HierarchyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function __construct(private HierarchyService $hierarchy) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $users = User::with('rol')
            ->when($request->filled('rol'), fn($q) => $q->whereHas('rol', fn($r) => $r->where('nombre', $request->rol)))
            ->when($request->filled('activo'), fn($q) => $q->where('activo', $request->boolean('activo')))
            ->when($request->filled('search'), fn($q) => $q->where(function ($q) use ($request) {
                $q->where('nombre', 'ilike', "%{$request->search}%")
                  ->orWhere('apellido_paterno', 'ilike', "%{$request->search}%")
                  ->orWhere('email', 'ilike', "%{$request->search}%");
            }))
            ->orderBy('apellido_paterno')
            ->paginate($request->integer('per_page', 20));

        return UserResource::collection($users);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        $this->hierarchy->insertNode($user, $request->jefe_id);

        return response()->json(new UserResource($user->load('rol')), 201);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json(new UserResource($user->load('rol', 'jefe')));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $jefeAnterior = $user->jefe_id;

        $user->update($request->validated());

        if ($request->has('jefe_id') && $request->jefe_id !== $jefeAnterior) {
            $this->hierarchy->moveNode($user, $request->jefe_id);
        }

        return response()->json(new UserResource($user->fresh()->load('rol')));
    }

    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente.']);
    }

    public function restore(int $id): JsonResponse
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return response()->json(new UserResource($user->load('rol')));
    }
}
