<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[ Fillable([

    'categoria_id',
    'nome',
    'descricao',
    'preco',
    'stock',
    'img',
    'status',
])]

class Produto extends Model {

    protected function casts(): array {

        return [
                'price' => 'decimal:2',
                'status' =>'boolean'
            ];

    }

    function categoria():BelongsTo {

        return $this->belongsTo(Categoria::class,'categoria_id');
        
    }
}
