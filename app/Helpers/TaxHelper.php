<?php

namespace App\Helpers;

class TaxHelper
{
    /**
     * Calculate rate and tax details from inclusive rate.
     *
     * @param float $inclusiveRate   Rate including tax
     * @param float $cgstPercent     CGST %
     * @param float $sgstPercent     SGST %
     * @param float $igstPercent     IGST %
     * @param float $quantity        Quantity (optional, for total)
     * @return array
     */
    public static function calculateFromInclusiveRate(
        float $inclusiveRate,
        float $cgstPercent = 0,
        float $sgstPercent = 0,
        float $igstPercent = 0,
        float $quantity = 1
    ): array {
        $totalTaxPercent = $cgstPercent + $sgstPercent + $igstPercent;

        // exclusive rate (without tax)
        $exclusiveRate = $inclusiveRate / (1 + ($totalTaxPercent / 100));

        // per item tax amounts
        $cgstAmount = $exclusiveRate * ($cgstPercent / 100);
        $sgstAmount = $exclusiveRate * ($sgstPercent / 100);
        $igstAmount = $exclusiveRate * ($igstPercent / 100);

        // totals
        $amount = $exclusiveRate * $quantity;
        $taxAmount = ($cgstAmount + $sgstAmount + $igstAmount) * $quantity;
        $totalAmount = $inclusiveRate * $quantity;

        return [
            'exclusive_rate' => round($exclusiveRate, 2),
            'cgst_amount'    => round($cgstAmount, 2),
            'sgst_amount'    => round($sgstAmount, 2),
            'igst_amount'    => round($igstAmount, 2),
            'amount'         => round($amount, 2),
            'tax_amount'     => round($taxAmount, 2),
            'total_amount'   => round($totalAmount, 2),
        ];
    }

      /**
     * Calculate inclusive rate and tax details from exclusive rate.
     *
     * @param float $rate          Exclusive rate (without GST)
     * @param float $cgstPercent   CGST %
     * @param float $sgstPercent   SGST %
     * @param float $igstPercent   IGST %
     * @param float $quantity      Quantity (optional, for totals)
     * @return array
     */
    public static function calculateInclusiveRate(
        float $rate,
        float $cgstPercent = 0,
        float $sgstPercent = 0,
        float $igstPercent = 0,
        float $quantity    = 1
    ): array {
        $totalTaxPercent = $cgstPercent + $sgstPercent + $igstPercent;

        // Inclusive rate = exclusive rate + tax amount
        $inclusiveRate = $rate * (1 + ($totalTaxPercent / 100));

        // per-item tax amount
        $cgstAmount = $rate * ($cgstPercent / 100);
        $sgstAmount = $rate * ($sgstPercent / 100);
        $igstAmount = $rate * ($igstPercent / 100);

        // totals
        $amount      = $rate * $quantity;
        $taxAmount   = ($cgstAmount + $sgstAmount + $igstAmount) * $quantity;
        $totalAmount = $inclusiveRate * $quantity;

        return [
            'inclusive_rate' => round($inclusiveRate, 2),
            'cgst_amount'    => round($cgstAmount, 2),
            'sgst_amount'    => round($sgstAmount, 2),
            'igst_amount'    => round($igstAmount, 2),
            'amount'         => round($amount, 2),
            'tax_amount'     => round($taxAmount, 2),
            'total_amount'   => round($totalAmount, 2),
        ];
    }
}
