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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');

            $table->bigInteger('voucher_serial');
            $table->string('voucher_number')->unique();

            $table->foreignId('account_id')->nullable()->constrained('accounts')->nullOnDelete(); // supplier
            $table->sting('account_name')->nullable(); // supplier
            $table->sting('account_city')->nullable(); // supplier city
            $table->foreignId('broker_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->sting('broker_name')->nullable(); // broker
            $table->sting('broker_city')->nullable(); // broker city
            $table->string('contact_number')->nullable();
            $table->integer('delivery_days')->nullable();
            $table->date('order_date')->nullable();
            $table->date('due_date')->nullable();

            // Totals
            $table->decimal('total_quantity', 15, 4)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total_tax', 15, 2)->default(0);
            $table->decimal('round_off', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);

            // GST info
            $table->enum('tax_type', ['local', 'interstate'])->nullable(); // CGST+SGST or IGST

            // Other
            $table->string('status')->default('draft');
            $table->text('remarks')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
