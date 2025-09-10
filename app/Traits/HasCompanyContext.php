<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
trait HasCompanyContext
{
    public static function bootHasCompanyContext()
    {
        static::creating(function ($model) {
            // Company
            if (session()->has('company_id') && empty($model->company_id)) {
                $model->company_id = session('company_id');
            }


            // Created By
            if (Auth::check() && empty($model->created_by)) {
                $model->created_by = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });

        static::deleting(function ($model) {
            if (Auth::check()) {
                $model->deleted_by = Auth::id();
                $model->saveQuietly(); // avoid recursion
            }
        });
    }
}
