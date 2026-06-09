<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'nombre'           => $this->nombre,
            'apellido_paterno' => $this->apellido_paterno,
            'apellido_materno' => $this->apellido_materno,
            'nombre_completo'  => $this->nombre_completo,
            'email'            => $this->email,
            'activo'           => $this->activo,
            'rol'              => $this->whenLoaded('rol', fn() => [
                'id'           => $this->rol->id,
                'nombre'       => $this->rol->nombre,
                'display_name' => $this->rol->display_name,
                'nivel'        => $this->rol->nivel,
                'puede_registrar_actividades' => $this->rol->puede_registrar_actividades,
            ]),
            'jefe_id'          => $this->jefe_id,
            'created_at'       => $this->created_at?->toISOString(),
        ];
    }
}
