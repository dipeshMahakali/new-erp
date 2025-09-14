<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes,HasCompanyContext;

    protected $fillable = [
        'name','print_name', 'uqc','code','uuid', 'company_id', 'created_by', 'updated_by', 'deleted_by',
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

    public function mainUnitConversion()
    {
        return $this->hasMany(UnitConversion::class, 'main_unit_id');
    }

    public function subUnitConversion()
    {
        return $this->hasMany(UnitConversion::class, 'sub_unit_id');
    }

    public static function nextCode(): int
    {
        $maxCode = self::withTrashed()
            ->where('company_id',session('company_id'))
            ->max('code');
        
        if (!$maxCode) {
            return 1000;
        }
        
        if (!$maxCode) {
            throw new \Exception("Error In Code Generation.");
        }

        return $maxCode + 1;
    }
}
