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
        'price' => 'float',
        'sale_price' => 'float',
        'active' => 'boolean',
        'featured' => 'boolean',
    ];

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