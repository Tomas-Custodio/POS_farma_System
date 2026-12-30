<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'produto_id',
        'lote_id',
        'quantidade',
        'preco_unitario',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }
}
