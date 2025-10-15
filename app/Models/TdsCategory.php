<?php

namespace App\Models;

use App\Traits\HasCompanyContext;


class TdsCategory extends BaseMaster
{
    use HasCompanyContext;
    public const TYPES = ['tds', 'tcs', 'higher'];

    protected $fillable = [                
        'uuid',
        'section',
        'category_name',
        'description',
        'rate',
        'type',
        'applicable_to',        
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

}
