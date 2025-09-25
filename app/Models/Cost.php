<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cost extends Model
{
    const REGIONAL_TYPE = 'regional';
    const FINAL_TYPE = 'final';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'cost_name_id',
        'type',
        'amount',
        'costable_id',
        'costable_type',
        'season'
    ];

    protected $table = 'costs';

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function name()
    {
        return $this->belongsTo('App\Models\CostName', 'cost_name_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function costable()
    {
        return $this->morphTo();
    }

    /**
     * @param $reservationName
     * @return mixed
     */
    public static function getReservationPerformances($reservationName)
    {
        return self::where('cost_name_id', CostName::getReservationName($reservationName)->id)->firstOrFail();
    }

    /**
     * @param array $data
     */
    public function updateAmountMany(array $data)
    {
        $whenStatement = '';
        $ids = '';

        foreach ($data as $cost) {

            if (isset($cost['id']) && isset($cost['amount'])) {

                $id = $cost['id'];
                $amount = $cost['amount'];

                $whenStatement .= " WHEN $id THEN $amount";

                $ids .= ",$id";
            }
        }

        if (strlen($ids) && strlen($whenStatement)) {

            $ids = substr($ids, 1);

            DB::update("update $this->table set amount = (CASE id $whenStatement END) WHERE id IN ($ids)");
        }
    }
}
