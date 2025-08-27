<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class TaxCategory extends Model
{
    use SoftDeletes,HasCompanyContext;

    protected $fillable = [
        'uuid', 'company_id', 'name', 'type', 'cgst', 'sgst', 'igst', 'status','created_by', 'updated_by', 'deleted_by',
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

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->company_id) && session()->has('company_id')) {
                $model->company_id = session('company_id');
            }
        });

         static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });

        static::deleting(function ($model) {
            if (auth()->check()) {
                $model->deleted_by = auth()->id();
                // prevent recursion: use saveQuietly()
                $model->saveQuietly();
            }
        });

    }
}
