<?php

namespace App\Models;

use App\Models\Event\Event;
use Illuminate\Database\Eloquent\Model;

class CostName extends Model
{
    const MEDIA = [self::STUDENT_MEDIA, self::SIBLING_MEDIA, 'media_fee_add_sibling'];
    const TIME = ['three_min_ext_time', 'six_min_ext_time', 'eight_min_ext_time'];
    const PHOTO = ['first_photo', 'next_photo'];
    const TITLE = ['pre_registered', 'on_site'];

    const RESERVATION_PERFORMANCES = 'reservation_performances';

    const EARLY_BIRD = 'early_bird';
    const EARLY_BIRD_PLUS = 'early_bird_plus';
    const FULL_PRICE = 'full_price';

    const STUDENT_MEDIA = 'media_fee_student';
    const SIBLING_MEDIA = 'media_fee_2nd_sibling';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
    ];

    /**
     * @param $reservationName
     * @return mixed
     */
    public static function getReservationName($reservationName)
    {
        return self::where('name', $reservationName)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getEarlyBird()
    {
        return self::where('name', self::EARLY_BIRD)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getEarlyBirdPlus()
    {
        return self::where('name', self::EARLY_BIRD_PLUS)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getFullPrice()
    {
        return self::where('name', self::FULL_PRICE)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getStudentMedia()
    {
        return self::where('name', self::STUDENT_MEDIA)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getSiblingMedia()
    {
        return self::where('name', self::SIBLING_MEDIA)->firstOrFail();
    }

    /**
     * @param int $days
     * @return mixed
     */
    public static function getCostByDay(int $days)
    {
        $costName = CostName::getFullPrice();
        $preDeadline = (int)Event::PRE_DEADLINE;

        if ($days >= $preDeadline) {
            $costName = CostName::getEarlyBirdPlus();
        }
        if ($days < $preDeadline && $days > (int)Event::DEADLINE) {
            $costName = CostName::getEarlyBird();
        }

        return $costName;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function costs()
    {
        return $this->hasMany('App\Models\Cost');
    }
}
