<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillSundry extends BaseMaster
{
    use HasCompanyContext;

    public const BILL_SUNDRY_TYPE = ['additive', 'subtractive'];
    public const BILL_SUNDRY_AMOUNT_ROUND_OFF = ['yes', 'no'];
    public const PURCHASE_ADJUST_IN_AMOUNT = ['yes', 'no'];
    public const PURCHASE_ADJUST_IN_PARTY_AMOUNT = ['yes', 'no'];
    public const SALE_ADJUST_IN_AMOUNT = ['yes', 'no'];
    public const SALE_ADJUST_IN_PARTY_AMOUNT = ['yes', 'no'];
    public const PURCHASE_ACCOUNT_TYPE = ['specify_account', 'specify_account_in_voucher'];
    public const PURCHASE_PARTY_ACCOUNT_TYPE = ['specify_account', 'specify_account_in_voucher'];
    public const SALE_ACCOUNT_TYPE = ['specify_account', 'specify_account_in_voucher'];
    public const SALE_PARTY_ACCOUNT_TYPE = ['specify_account', 'specify_account_in_voucher'];

    public const PURCHASE_POST_OVER_AND_ABOVE = ['yes', 'no'];
    public const SALE_POST_OVER_AND_ABOVE = ['yes', 'no'];
    

    protected $fillable = [
        'uuid',
        'name',
        'print_name',
        'company_id',
        'bill_sundry_type',
        'default_value',
        'bill_sundry_amount_round_off',
        'purchase_adjust_in_amount',
        'purchase_account_type',
        'purchase_account_id',
        'purchase_adjust_in_party_amount',
        'purchase_party_account_type',
        'purchase_party_account_id',
        'purchase_post_over_and_above',
        'sale_adjust_in_amount',
        'sale_account_type',
        'sale_account_id',
        'sale_adjust_in_party_amount',
        'sale_party_account_type',
        'sale_party_account_id',
        'sale_post_over_and_above'
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function purchaseAccount()
    {
        return $this->belongsTo(Account::class, 'purchase_account_id');
    }

    public function purchasePartyAccount()
    {
        return $this->belongsTo(Account::class, 'purchase_party_account_id');
    }

    public function saleAccount()
    {
        return $this->belongsTo(Account::class, 'sale_account_id');
    }

    public function salePartyAccount()
    {
        return $this->belongsTo(Account::class, 'sale_party_account_id');
    }
}
