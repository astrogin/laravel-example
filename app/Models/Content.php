<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{

    const RELEASE_FORM = 'release_form';
    const ENTRY_FEES_PDF = 'entry_fees_pdf';
    const GOLDEN_TICKET_PDF = 'golden_ticket_pdf';
    const CANADIAN_EXCHANGE_PDF = 'canadian_exchange_pdf';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'description'
    ];
}
