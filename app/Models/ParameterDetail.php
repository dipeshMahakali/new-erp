<?php

namespace App\Models;

use App\Traits\HasCompanyContext;

class ParameterDetail extends BaseMaster
{
    use HasCompanyContext;

    protected $fillable = [
        'parameter_id','from','to','difference','rebate','premium',
    ];

    
    public function dairyParameter(){
        return $this->belongsTo(DairyParameter::class,'parameter_id');
    }
}
