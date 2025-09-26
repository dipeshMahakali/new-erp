<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Company extends BaseMaster
{
    public const TYPE_OF_DEALER = ['regular','composition','unregistered','consumer','overseas'];

    protected $fillable = [
        'name',
        'print_name',
        'country',
        'state',
        'address',
        'cin',
        'it_pan',
        'email',
        'gst_number',
        'type_of_dealer'
    ];


    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
