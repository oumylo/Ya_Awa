<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = ['code', 'percent', 'active', 'expires_at'];

    protected $casts = [
        'active' => 'boolean',
        'expires_at' => 'date',
    ];

    // DEMANDE 07 : un code est utilisable s'il est actif et pas expiré
    public function isUsable(): bool
    {
        if (! $this->active) {
            return false;
        }

        return $this->expires_at === null || $this->expires_at->endOfDay()->isFuture();
    }
}
