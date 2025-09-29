<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DefaultSaleTypeSeeder extends Seeder
{
    public function run()
    {
        $saleTypes = [
            ['name' => 'Local Nil Rated', 'region' => 'local', 'taxation_type' => 'nil_rated', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central Nil Rated', 'region' => 'central', 'taxation_type' => 'nil_rated', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],

            ['name' => 'Local Exempted', 'region' => 'local', 'taxation_type' => 'exempt', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central Exempted', 'region' => 'central', 'taxation_type' => 'exempt', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],

            ['name' => 'Local Non-GST', 'region' => 'local', 'taxation_type' => 'non_gst', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central Non-GST', 'region' => 'central', 'taxation_type' => 'non_gst', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],

            ['name' => 'Local Zero Rated', 'region' => 'local', 'taxation_type' => 'zero_rated', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central Zero Rated', 'region' => 'central', 'taxation_type' => 'zero_rated', 'cgst' => null, 'sgst' => null, 'igst' => null, 'transaction_type' => 'domestic'],

            ['name' => 'Local - 5%', 'region' => 'local', 'taxation_type' => 'taxable', 'cgst' => 2.50, 'sgst' => 2.50, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central - 5%', 'region' => 'central', 'taxation_type' => 'taxable', 'cgst' => null, 'sgst' => null, 'igst' => 5.00, 'transaction_type' => 'domestic'],

            ['name' => 'Local - 12%', 'region' => 'local', 'taxation_type' => 'taxable', 'cgst' => 6.00, 'sgst' => 6.00, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central - 12%', 'region' => 'central', 'taxation_type' => 'taxable', 'cgst' => null, 'sgst' => null, 'igst' => 12.00, 'transaction_type' => 'domestic'],

            ['name' => 'Local - 18%', 'region' => 'local', 'taxation_type' => 'taxable', 'cgst' => 9.00, 'sgst' => 9.00, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central - 18%', 'region' => 'central', 'taxation_type' => 'taxable', 'cgst' => null, 'sgst' => null, 'igst' => 18.00, 'transaction_type' => 'domestic'],

            ['name' => 'Local - 28%', 'region' => 'local', 'taxation_type' => 'taxable', 'cgst' => 14.00, 'sgst' => 14.00, 'igst' => null, 'transaction_type' => 'domestic'],
            ['name' => 'Central - 28%', 'region' => 'central', 'taxation_type' => 'taxable', 'cgst' => null, 'sgst' => null, 'igst' => 28.00, 'transaction_type' => 'domestic'],
        ];

        $saleTypes = array_map(function ($type) {
            $type['slug'] = Str::slug($type['name']);
            return $type;
        }, $saleTypes);

        DB::table('default_sale_types')->upsert(
            $saleTypes,
            ['slug'],
            ['name', 'region', 'taxation_type', 'cgst', 'sgst', 'igst', 'slug']
        );
    }
}
