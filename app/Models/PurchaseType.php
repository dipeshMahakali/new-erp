<?php

namespace App\Models;

use App\Models\BaseMaster;

class PurchaseType extends BaseMaster
{
    protected $fillable = [
        'uuid',
        'company_id',
        'name',
        'specify_account',
        'taxation_type',
        'region',
        'sgst',
        'igst',
        'cgst',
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

    public function accounts()
    {
        return $this->hasMany(AccountTaxDetail::class, 'account_id');
    }

    public function specifyAccount()
    {
        return $this->belongsTo(Account::class, 'specify_account');
    }
}
