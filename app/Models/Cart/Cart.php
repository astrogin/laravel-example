<?php

namespace App\Models\Cart;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
    ];

    protected $appends = [
        'total',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function performances()
    {
        return $this->belongsToMany('App\Models\Performance\Performance', 'cart_performances', 'cart_id', 'performance_id');
    }

    /**
     * @return int|string
     */
    public function getTotalAttribute()
    {
        $total = 0;

        foreach ($this->performances as $performance) {

            $total = bcadd($total, $performance->total_amount);
        }

        return $total;
    }
}
