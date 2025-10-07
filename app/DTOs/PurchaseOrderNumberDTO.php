<?php

namespace App\DTOs;

class PurchaseOrderNumberDTO
{
    public function __construct(
        public int $serial,
        public string $order_number
    ) {}
}