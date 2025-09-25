<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'subject',
        'description',
        'sender_name',
        'sender_address',
        'bcc_address',
        'recipient_addresses',
        'template',
    ];

    /**
     * @param $value
     */
    public function setRecipientAddressesAttribute($value)
    {
        if ($value) {

            $this->attributes['recipient_addresses'] = json_encode($value);
        }
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getRecipientAddressesAttribute($value)
    {
        if ($value && is_string($value)) {

            return json_decode($value);
        }

        return $value;
    }
}
