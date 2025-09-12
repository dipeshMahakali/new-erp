<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountTaxDetail extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'account_id', 'type_of_dealer', 'filing_frequency', 'gst_number',
        'tax_category_id', 'hsn_sac_code', 'itc_eligibility', 'rcm_nature','pan','tin','tax_type','gst_type'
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
