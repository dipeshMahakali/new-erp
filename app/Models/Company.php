<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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
        'gst_number',
        'type_of_dealer'
    ];

    protected static function booted()
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('status', true);
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
