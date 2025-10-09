<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
     protected $fillable = [
          'purchase_order_id',
          'item_id',
          'item_name',
          'unit_name',
          'hsn_sac_code',
          'condition_id',
          'condition_name',
          'ordered_qty',
          'received_qty',
          'remaining_qty',
          'rate',
          'inclusive_rate',
          'discount',
          'taxable_amount',
          'cgst_rate',
          'sgst_rate',
          'igst_rate',
          'cgst_amount',
          'sgst_amount',
          'igst_amount',
          'tax_amount',
          'amount',
          'net_amount',
          'is_closed',
          'remarks'
     ];
}
