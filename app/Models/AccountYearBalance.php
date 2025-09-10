<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountYearBalance extends Model
{
    protected $fillable = [
        'company_id', 'account_id', 'financial_year_id', 'opening_balance',
        'opening_type', 'closing_balance', 'closing_type'
    ];

    // Relation
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
