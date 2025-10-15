<?php

namespace App\Models;

use App\Traits\HasCompanyContext;

class Account extends BaseMaster
{
    use HasCompanyContext;

    public const IS_BILLWISE = ['yes', 'no'];
    public const PARTY_TYPE = ['customer', 'supplier', 'broker', 'account'];
    public const LOCAL = 'local';
    public const INTERSTATE = 'interstate';

    protected $fillable = [
        'uuid', 'company_id', 'account_group_id', 'code', 'name', 'print_name', 'city','postal_code',
        'address_one', 'address_two', 'mobile_number','whatsapp_number','email','is_billwise','state_id','country_id','is_active', 'created_by', 'updated_by', 'deleted_by','party_type'
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    // Relations
    public function bankDetail()
    {
        return $this->hasOne(AccountBankDetail::class);
    }

    public function taxDetail()
    {
        return $this->hasOne(AccountTaxDetail::class);
    }


    public function preference()
    {
        return $this->hasOne(AccountPreference::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function accountGroup()
    {
        return $this->belongsTo(AccountGroup::class);
    }

    
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function taxCategory(){
        return $this->belongsTo(TaxCategory::class, 'tax_category_id');
    }

    public function yearBalances()
    {
        return $this->hasMany(AccountYearBalance::class, 'account_id');
    }

    public function currentYearBalance()
    {
        return $this->hasOne(AccountYearBalance::class, 'account_id')
                    ->where('financial_year_id', session('financial_year_id'));
    }

    public function group()
    {
        return $this->belongsTo(AccountGroup::class, 'account_group_id');
    }
    public function bankDetails()
    {
        return $this->hasMany(AccountBankDetail::class, 'account_id');
    }

}
