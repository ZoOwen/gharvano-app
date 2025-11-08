<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'code',
        'name',
        'type',
        'color',
        'pattern',
        'gsm',
        'width',
        'cost',
        'price',
        'uom',
        'active',
    ];

}
