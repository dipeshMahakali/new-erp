<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
     protected $fillable = ['purchase_order_id','destination_id','destination_name','item_id',
                         'item_name','item_code','quantity','unit_price','total_price','tax_id','tax_percent','tax_amount','discount_percent','discount_amount','net_amount'
                         
                    ];
}
