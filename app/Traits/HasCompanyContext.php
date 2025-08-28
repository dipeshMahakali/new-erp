<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait HasCompanyContext
{
    public static function bootHasCompanyContext()
    {
        // When creating record
        static::creating(function ($model) {
            if (session()->has('company_id')) {
                $model->company_id = $model->company_id ?? session('company_id');
            }

            if (session()->has('year_id' && $model->year_id)) {
                $model->year_id = $model->year_id ?? session('year_id');
            }

            if (Auth::check()) {
                $model->created_by = $model->created_by ?? Auth::id();
            }
        });

        // When updating record
        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });

        // When soft-deleting record
        static::deleting(function ($model) {
            if (Auth::check()) {
                $model->deleted_by = Auth::id();
                $model->saveQuietly(); // prevent recursion
            }
        });
    }
}
