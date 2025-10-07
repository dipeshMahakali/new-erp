<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    // General
    const DEFAULT_DELIVERY_DAYS = 15;

    // Tax types
    const TAX_LOCAL       = 'local';
    const TAX_INTERSTATE  = 'interstate';
    const TAX_TYPE        = [self::TAX_LOCAL, self::TAX_INTERSTATE];

    // Statuses
    const OPEN    = 'open';
    const CLOSE   = 'close';
    const CANCEL  = 'cancel';
}
