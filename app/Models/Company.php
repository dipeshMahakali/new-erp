<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'print_name',
        'country',
        'state',
        'address',
        'cin',
        'it_pan',
        'email',
        'gstin',
        'type_of_dealer'
    ];
}
