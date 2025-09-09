<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountYearBalance extends Model
{
    protected $fillable = [
        'account_id', 'beneficiary_name', 'bank_name', 'bank_branch_name',
        'bank_account_number', 'bank_ifsc', 'bank_account_type'
    ];

    // Relation
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
