<?php

namespace App\Models\Payment;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    const CREDIT_CARD = 'credit_card';
    //statuses
    const NEW = 'new';
    const SUCCESS = 'completed';
    const FAILED = 'failed';
    //for what we pay
    const RESERVATION = 'reservation_performances';
    const CART_PAYMENT = 'cart_payment';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
        'system_type',
        'payment_type',
        'amount',
        'status',
        'description',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions()
    {
        return $this->hasMany('App\Models\Payment\Transaction');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function studio()
    {
        return $this->belongsTo('App\Models\Studio\Studio');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function reservations()
    {
        return $this->belongsToMany('App\Models\Event\EventReservation', 'payment_reservations', 'payment_id', 'reservation_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function performances()
    {
        return $this->belongsToMany('App\Models\Performance\Performance', 'payment_performances', 'payment_id', 'performance_id');
    }
}
