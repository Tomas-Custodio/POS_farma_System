<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'subtotal',
        'desconto',
        'total',
        'metodo_pagamento',
        'status',
    ];

    // Um pedido pertence a um operador (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Um pedido tem vários itens
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    
}
