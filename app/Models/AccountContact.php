<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountContact extends Model
{
    protected $fillable = [
        'account_id', 'pin_code', 'mobile_number', 'whatsapp_number', 'email',
        'address', 'distance', 'country_id', 'state_id'
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
}
