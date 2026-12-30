<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable( ['nome','descricao'] )]

class Categoria extends Model
{
    
    public function produtos():Hasmany {

        return $this->hasMany(Produto::class,'categoria_id');
    }

}
