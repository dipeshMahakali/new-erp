<?php

namespace App\Models;

use App\Traits\HasCompanyContext;


class Godown extends BaseMaster
{
    use HasCompanyContext;

    protected $fillable = [
        'uuid',
        'destination_name ',
        'godown_name',
        'remark',
        'company_id',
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
