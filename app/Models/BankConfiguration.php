<?php

namespace App\Models;
use App\Traits\HasCompanyContext;

class BankConfiguration extends BaseMaster
{
     use HasCompanyContext;

    protected $fillable = [
        'uuid',
        'company_id',
        'bank_id',
        'rtgs_id',
        'cheque_id',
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
