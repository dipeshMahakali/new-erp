<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->string('destination_name')->nullable();
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->string('item_name')->nullable();

            $table->string('unit')->nullable();
            $table->string('hsn_code', 20)->nullable();

            // Quantity
            $table->decimal('ordered_qty', 15, 4)->default(0);
            $table->decimal('received_qty', 15, 4)->default(0);
            $table->decimal('remaining_qty', 15, 4)->default(0);

            // Pricing
            $table->decimal('rate', 15, 2)->default(0);
            $table->decimal('inclusive_rate', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);

            // Taxable & GST rates
            $table->decimal('taxable_amount', 15, 2)->default(0);
            $table->decimal('cgst_rate', 5, 2)->default(0);
            $table->decimal('sgst_rate', 5, 2)->default(0);
            $table->decimal('igst_rate', 5, 2)->default(0);
            $table->decimal('cgst', 15, 2)->default(0);
            $table->decimal('sgst', 15, 2)->default(0);
            $table->decimal('igst', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);

            // Totals
            $table->decimal('amount', 15, 2)->default(0); // before tax
            $table->decimal('net_amount', 15, 2)->default(0); // after tax

            $table->string('remarks')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_details');
    }
};
