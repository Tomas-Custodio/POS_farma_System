<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model {

    use HasFactory;

    protected $fillable = [
        'produto_id',
        'numero_lote',
        'data_validade',
        'quantidade_inicial',
        'quantidade_atual',
        'preco_compra',
        'ativo',
    ];

    protected $casts = [
        'data_validade' => 'date',
        'ativo' => 'boolean',
    ];

    // Um lote pertence a um produto (rótulo)
    public function produto() {

        return $this->belongsTo(Produto::class);
    }

    public function orderItems() {

        return $this->hasMany(OrderItem::class);
    }

}
