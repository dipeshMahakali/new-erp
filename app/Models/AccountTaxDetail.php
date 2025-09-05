<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountTaxDetail extends Model
{
    protected $fillable = [
        'account_id', 'type_of_dealer', 'filing_frequency', 'gst_number', 'tin_number',
        'pan_number', 'gst_type', 'tax_category', 'hsn_sac_code', 'itc_eligibility', 'rcm_nature'
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function taxCategory()
    {
        return $this->belongsTo(TaxCategory::class, 'tax_category');
    }
}
