<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    //
    protected $fillable = 
    [
     'name',
     'image',
     'old_price',
     'new_price',
    ];
}
