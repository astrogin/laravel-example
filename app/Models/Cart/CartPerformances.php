<?php

namespace App\Models\Cart;

use Illuminate\Database\Eloquent\Model;

class CartPerformances extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'cart_id',
        'performance_id',
    ];
}
