<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anio extends Model
{
    protected $table = 'anios';

    public $timestamps = false;

    protected $fillable = ['anio', 'activo'];

    protected function casts(): array
    {
        return [
            'activo'     => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true)->orderBy('anio', 'desc');
    }
}
