<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'oficines';

    protected $fillable = ['nom'];

    //No posem casts per que a la classe Categoria no tenim cap enum vinculat.

}
