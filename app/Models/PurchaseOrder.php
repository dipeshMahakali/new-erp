<?php

namespace App\Models;

use App\Traits\HasCompanyContext;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasCompanyContext;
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
        'uuid','order_number','financial_year_id','order_serial','order_no','company_id',
        'account_id','tax_type','destination_id','broker_id',
        'order_date','due_date','delivery_days','contract_number','remarks','status','grand_total','total_tax', 'total_quantity','sub_total','discount_amount','round_off','order_status','created_by','updated_by','deleted_by'
    ];

    public function details(){
        return $this->hasMany(PurchaseOrderDetail::class, 'purchase_order_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Updater user
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');

    }

    public function broker()
    {
        return $this->belongsTo(Account::class, 'broker_id', 'id');

    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id', 'id');

    }

    public function items()
    {
        return $this->hasManyThrough(
            Item::class,
            PurchaseOrderDetail::class,
            'purchase_order_id', // FK on details table
            'id',               // PK on items table
            'id',               // PK on purchase_orders
            'item_id'           // FK on details table
        );
    }
}
