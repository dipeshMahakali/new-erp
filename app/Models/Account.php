<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use SoftDeletes ,HasCompanyContext;

    protected $fillable = [
        'uuid', 'company_id', 'account_group_id', 'code', 'name', 'print_name', 'city','postal_code',
        'address_one', 'address_two', 'mobile_number','whatsapp_number','email','is_billwise','state_id','country_id','is_active', 'created_by', 'updated_by', 'deleted_by'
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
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

    // public function yearBalance($yearId)
    // {
    //     return $this->yearBalances()->where('financial_year_id', $yearId)->first();
    // }

    public function group()
    {
        return $this->belongsTo(AccountGroup::class, 'account_group_id');
    }
}
