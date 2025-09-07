<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;


class TaxCategory extends Model
{
    use SoftDeletes,HasCompanyContext;

    protected $fillable = [
        'code','uuid', 'company_id', 'name', 'type', 'cgst', 'sgst', 'igst','zero_tax_type', 'status','created_by', 'updated_by', 'deleted_by',
    ];

    protected $casts = [
        'cgst' => 'decimal:2',
        'sgst' => 'decimal:2',
        'igst' => 'decimal:2',
    ];


    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

     public function company()
    {
        return $this->belongsTo(Company::class);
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

    protected static function booted()
    {
        static::created(fn () => Cache::forget("tax_categories_list_" . session('company_id')));
        static::updated(fn () => Cache::forget("tax_categories_list_" . session('company_id')));
        static::deleted(fn () => Cache::forget("tax_categories_list_" . session('company_id')));
    }
    
    // Generate next sequential code
    public static function nextCode(string $type): int
    {
        $prefix = $type === 'goods' ? 1000 : 2000;

        $maxCode = self::withTrashed()->max('code');

        if (!$maxCode || $maxCode < $prefix) {
            return $prefix + 1; 
        }

        return $maxCode + 1;
    }
}
