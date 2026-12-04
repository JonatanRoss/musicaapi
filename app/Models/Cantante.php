<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cantante extends Model
{
    protected $table = 'cantantes';

    protected $fillable = [
        'nombre_artistico',
        'fecha_nacimiento',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date:Y-m-d',
            'activo' => 'boolean',
        ];
    }

    public function canciones(): HasMany
    {
        return $this->hasMany(Cancion::class, 'cantante_id');
    }
}
