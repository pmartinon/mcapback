<?php

namespace App\Services\Hierarchy;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class HierarchyService
{
    /**
     * Inserta un nuevo nodo en la closure table.
     * Debe llamarse después de crear el usuario.
     */
    public function insertNode(User $user, ?int $jefeId): void
    {
        DB::transaction(function () use ($user, $jefeId) {
            // Fila reflexiva (el nodo apunta a sí mismo)
            DB::table('user_hierarchy')->insert([
                'ancestor_id'   => $user->id,
                'descendant_id' => $user->id,
                'depth'         => 0,
            ]);

            if ($jefeId) {
                // Copiar todos los ancestros del jefe sumando 1 de profundidad
                DB::statement("
                    INSERT INTO user_hierarchy (ancestor_id, descendant_id, depth)
                    SELECT ancestor_id, ?, depth + 1
                    FROM user_hierarchy
                    WHERE descendant_id = ?
                ", [$user->id, $jefeId]);
            }
        });
    }

    /**
     * Mueve un nodo (y todo su subárbol) a un nuevo jefe.
     * Se llama cuando se reasigna el jefe_id de un usuario.
     */
    public function moveNode(User $user, ?int $nuevoJefeId): void
    {
        DB::transaction(function () use ($user, $nuevoJefeId) {
            // Eliminar conexiones con ancestros fuera del subárbol del usuario
            DB::statement("
                DELETE FROM user_hierarchy
                WHERE descendant_id IN (
                    SELECT descendant_id FROM user_hierarchy WHERE ancestor_id = ?
                )
                AND ancestor_id NOT IN (
                    SELECT descendant_id FROM user_hierarchy WHERE ancestor_id = ?
                )
            ", [$user->id, $user->id]);

            // Reinsertar conexiones desde el nuevo jefe
            if ($nuevoJefeId) {
                DB::statement("
                    INSERT INTO user_hierarchy (ancestor_id, descendant_id, depth)
                    SELECT supertree.ancestor_id, subtree.descendant_id,
                           supertree.depth + subtree.depth + 1
                    FROM user_hierarchy supertree
                    CROSS JOIN user_hierarchy subtree
                    WHERE supertree.descendant_id = ?
                    AND subtree.ancestor_id = ?
                ", [$nuevoJefeId, $user->id]);
            }
        });
    }

    /**
     * Retorna todos los IDs de descendientes del usuario (incluyéndose a sí mismo).
     */
    public function getDescendantIds(int $userId): array
    {
        return DB::table('user_hierarchy')
            ->where('ancestor_id', $userId)
            ->pluck('descendant_id')
            ->toArray();
    }

    /**
     * Retorna el árbol de subordinados con estructura anidada.
     */
    public function getSubtree(int $userId): array
    {
        $nodes = DB::table('user_hierarchy as uh')
            ->join('users as u', 'u.id', '=', 'uh.descendant_id')
            ->join('roles as r', 'r.id', '=', 'u.rol_id')
            ->where('uh.ancestor_id', $userId)
            ->where('uh.depth', '>', 0)
            ->select('u.id', 'u.nombre', 'u.apellido_paterno', 'u.jefe_id', 'r.nombre as rol', 'r.display_name', 'uh.depth')
            ->orderBy('uh.depth')
            ->orderBy('u.apellido_paterno')
            ->get();

        return $this->buildTree($nodes->toArray(), $userId);
    }

    private function buildTree(array $nodes, int $parentId): array
    {
        $tree = [];
        foreach ($nodes as $node) {
            if ($node->jefe_id === $parentId) {
                $node->children = $this->buildTree($nodes, $node->id);
                $tree[] = $node;
            }
        }
        return $tree;
    }
}
