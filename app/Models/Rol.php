<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'nombre',
        'display_name',
        'nivel',
        'puede_registrar_actividades',
    ];

    protected function casts(): array
    {
        return [
            'puede_registrar_actividades' => 'boolean',
        ];
    }

    public function users()
    {
        return $this->hasMany(User::class, 'rol_id');
    }
}
