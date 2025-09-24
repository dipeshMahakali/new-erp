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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
            
            $table->string('name');
            $table->string('sku');
            $table->string('print_name');
            $table->foreignId('item_group_id')->nullable()->constrained('item_groups')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->foreignId('tax_category_id')->nullable()->constrained('tax_categories')->nullOnDelete();
            $table->string('hsn_sac_code')->nullable();
            $table->foreignId('specify_sales_acc_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->foreignId('specify_purchase_acc_id')->nullable()->constrained('accounts')->nullOnDelete();
            $table->enum('is_maintain_stock_balance', ['yes','no']);
            
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
            
            $table->unique(['company_id', 'name', 'deleted_at']);
            $table->unique(['company_id', 'sku', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
