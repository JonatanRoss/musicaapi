<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cancion extends Model
{
    protected $table = 'canciones';

    protected $fillable = [
        'nombre',
        'cantante_id',
        'duracion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'cantante_id' => 'integer',
            'duracion' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function cantante(): BelongsTo
    {
        return $this->belongsTo(Cantante::class, 'cantante_id');
    }
}
