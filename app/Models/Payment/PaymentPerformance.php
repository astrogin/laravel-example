<?php

namespace App\Models\Payment;

use Illuminate\Database\Eloquent\Model;

class PaymentPerformance extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'payment_id',
        'performance_id',
    ];
}
