<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends BaseMaster
{
    use HasCompanyContext;

    protected $fillable = [
        'uuid', 'company_id', 'item_group_id','unit_id','tax_category_id', 'code', 'name', 'print_name','created_by', 'updated_by', 'deleted_by','is_maintain_stock_balance','sku','hsn_sac_code'
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function itemGroup()
    {
        return $this->belongsTo(ItemGroup::class, 'item_group_id');
    }

    public function taxCategory()
    {
        return $this->belongsTo(TaxCategory::class, 'tax_category_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function yearBalances()
    {
        return $this->hasMany(ItemYearBalance::class, 'item_id');
    }

    public function currentYearBalance()
    {
        return $this->hasOne(ItemYearBalance::class, 'item_id')
                    ->where('financial_year_id', session('financial_year_id'));
    }
}
