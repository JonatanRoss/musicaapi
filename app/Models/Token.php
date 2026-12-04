<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Token extends Model
{
    protected $table = 'tokens';

    protected $fillable = [
        'user_id',
        'jti',
        'expira_en',
        'revocado',
    ];

    protected function casts(): array
    {
        return [
            'expira_en' => 'datetime',
            'revocado' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function esValido(): bool
    {
        return ! $this->revocado && $this->expira_en->isFuture();
    }
}
