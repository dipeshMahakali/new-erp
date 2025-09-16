<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes ,HasCompanyContext;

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

    public static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            $lastSku = Item::where('company_id', $item->company_id)
                        ->withTrashed()->max('sku');

            // Remove prefix if you add one
            $nextNumber = $lastSku ? intval(preg_replace('/[^0-9]/', '', $lastSku)) + 1 : 1;

            $item->sku = 'SKU-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT); 
            // Result: SKU-00001, SKU-00002, ...
        });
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
