<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\HasMany;

class Category extends Model
{
    protected $filable = [
        'name',
        'color',
        'image'
    ];

     public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function toCatalogArray(){
        return [
            'name' => $this->name,
            'color' => $this->color,
            'image' => $this->image
        ];
    }
}
