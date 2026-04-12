<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model   // ← Mayúscula
{
    use HasFactory;

    protected $fillable = ['user_id', 'metodo_pago'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')
            ->withPivot('price', 'cantidad')
            ->withTimestamps();
    }
}