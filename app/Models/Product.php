<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'origin',
        'description',
        'unit',
        'price',
        'sale_price',
        'stock',
        'image',
        'active',
        'featured',
    ];

    protected $casts = [
        'price' => 'integer',
        'sale_price' => 'integer',
        'active' => 'boolean',
        'featured' => 'boolean',
    ];

    // DEMANDES 05 / 24 : le prix réellement payé (promo si elle est valable)
    public function effectivePrice(): int
    {
        if ($this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price) {
            return (int) $this->sale_price;
        }

        return (int) $this->price;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function toCatalogArray(): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'origin' => $this->origin,
            'description' => $this->description,
            'unit' => $this->unit,
            'price' => $this->price,
            'sale_price' => $this->sale_price,
            'stock' => $this->stock,
            'image' => $this->image,
            'active' => $this->active,
            'featured' => $this->featured,
        ];
    }
}