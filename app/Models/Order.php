<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Habilitamos los campos para que se puedan guardar en masa sin errores
    protected $fillable = [
        'product_id',
        'customer_name',
        'total',
        'status',
        'stripe_payment_id'
    ];

    // Relación inversa con Producto (opcional, pero buena práctica)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}