<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    const DEFAULT_DELIVERY_DAYS = 15;
    const TAX_TYPE = ['local', 'interstate'];
}
