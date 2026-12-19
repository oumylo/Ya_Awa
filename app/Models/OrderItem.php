<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['product_id', 'name', 'unit', 'unit_price', 'quantity', 'line_total'];

    public function toApiArray(): array
    {
        return [
            'product_id' => $this->product_id,
            'name' => $this->name,
            'unit' => $this->unit,
            'unit_price' => (int) $this->unit_price,
            'quantity' => (int) $this->quantity,
            'line_total' => (int) $this->line_total,
        ];
    }
}
