<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class TaxCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'company_id', 'name', 'type', 'cgst', 'sgst', 'igst', 'status'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->company_id) && session()->has('company_id')) {
                $model->company_id = session('company_id');
            }
        });

    }
}
