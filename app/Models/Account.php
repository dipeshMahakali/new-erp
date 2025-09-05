<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use SoftDeletes ,HasCompanyContext;

    protected $fillable = [
        'uuid', 'company_id', 'account_group_id', 'code', 'name', 'alias', 'print_name',
        'is_billwise', 'is_system', 'is_active', 'created_by', 'updated_by', 'deleted_by'
    ];

    // Relations
    public function bankDetail()
    {
        return $this->hasOne(AccountBankDetail::class);
    }

    public function taxDetail()
    {
        return $this->hasOne(AccountTaxDetail::class);
    }

    public function contact()
    {
        return $this->hasOne(AccountContact::class);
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

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
