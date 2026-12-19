<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // DEMANDE 16 : les statuts et les seules transitions autorisées
    public const STATUSES = [
        'EN_ATTENTE' => 'En attente',
        'CONFIRMEE' => 'Confirmée',
        'EN_PREPARATION' => 'En préparation',
        'PRETE' => 'Prête',
        'TERMINEE' => 'Terminée',
        'ANNULEE' => 'Annulée',
    ];

    public const TRANSITIONS = [
        'EN_ATTENTE' => ['CONFIRMEE', 'ANNULEE'],
        'CONFIRMEE' => ['EN_PREPARATION', 'ANNULEE'],
        'EN_PREPARATION' => ['PRETE', 'ANNULEE'],
        'PRETE' => ['TERMINEE', 'ANNULEE'],
        'TERMINEE' => [],
        'ANNULEE' => [],
    ];

    protected $fillable = [
        'reference', 'customer_name', 'phone', 'zone_id', 'fulfillment_mode', 'address', 'note',
        'status', 'promo_code', 'discount_label', 'subtotal', 'discount', 'delivery_fee', 'total',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(OrderEvent::class)->orderBy('created_at')->orderBy('id');
    }

    public function canMoveTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'customer_name' => $this->customer_name,
            'phone' => $this->phone,
            'zone' => $this->zone?->name,
            'zone_id' => $this->zone_id,
            'fulfillment_mode' => $this->fulfillment_mode,
            'address' => $this->address,
            'note' => $this->note,
            'status' => $this->status,
            'promo_code' => $this->promo_code,
            'discount_label' => $this->discount_label,
            'subtotal' => (int) $this->subtotal,
            'discount' => (int) $this->discount,
            'delivery_fee' => (int) $this->delivery_fee,
            'total' => (int) $this->total,
            'created_at' => $this->created_at?->toIso8601String(),
            'items' => $this->items->map(fn ($item) => $item->toApiArray())->values(),
            'events' => $this->events->map(fn ($event) => [
                'status' => $event->status,
                'label' => $event->label,
                'created_at' => $event->created_at?->toIso8601String(),
            ])->values(),
            'next_statuses' => self::TRANSITIONS[$this->status] ?? [],
        ];
    }
}
