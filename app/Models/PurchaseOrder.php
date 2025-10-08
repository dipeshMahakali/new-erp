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

    protected $fillable = [
        'financial_year_id','order_serial','order_no','company_id','account_name','account_id','tax_type'
        ,'account_city','broker_name','destination_name','destination_id','broker_id','broker_city',
        'order_date','due_date','delivery_days','contract_number','remarks','status','grand_total','total_tax', 'total_quantity','sub_total'

    ];

    public function details(){
        return $this->hasMany(PurchaseOrderDetail::class, 'purchase_order_id', 'id');
    }
}
