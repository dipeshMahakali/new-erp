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
        // Schema::create('bill_sundries', function (Blueprint $table) {
        //     $table->id();
        //     $table->uuid('uuid')->unique();
            
        //     $table->string('name'); 
        //     $table->string('print_name'); 
            
        //     $table->enum('bill_sundry_type', ['additive', 'subtractive']); 
        
        //     $table->decimal('default_value', 15, 3)->default(0); 
        
        //     $table->enum('bill_sundry_nature', ['tds', 'gst','other']); 
            
        //     $table->enum('bill_sundry_amount_round_off', ['yes', 'no'])->default('no');

        //     $table->enum('purchase_adjust_in_amount',['yes','no']);
        //     $table->enum('purchase_account_type',['specify_account','specify_account_in_voucher'])->nullable();
        //     $table->foreignId('purchase_account_id')->nullable()->constrained('accounts')->onDelete('set null');
        //     $table->enum('purchase_adjust_in_party_amount',['yes','no']);
        //     $table->enum('purchase_party_account_type',['specify_account','specify_account_in_voucher'])->nullable();
        //     $table->foreignId('purchase_party_account_id')->nullable()->constrained('accounts')->onDelete('set null');
        //     $table->enum('purchase_post_over_and_above',['yes','no'])->default('no');

        //     $table->enum('sale_adjust_in_amount',['yes','no']);
        //     $table->enum('sale_account_type',['specify_account','specify_account_in_voucher'])->nullable();
        //     $table->foreignId('sale_account_id')->nullable()->constrained('accounts')->onDelete('set null');
        //     $table->enum('sale_adjust_in_party_amount',['yes','no']);
        //     $table->enum('sale_party_account_type',['specify_account','specify_account_in_voucher'])->nullable();
        //     $table->foreignId('sale_party_account_id')->nullable()->constrained('accounts')->onDelete('set null');
        //     $table->enum('sale_post_over_and_above',['yes','no'])->default('no');
        //     $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
        //     $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        //     $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        //     $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
        //     $table->boolean('status')->default(true); 
        //     $table->softDeletes();
        //     $table->timestamps();

        //     $table->unique(['company_id', 'name']);
        // });

        Schema::create('bill_sundries', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
        
            
            $table->string('name');
            $table->string('print_name');
            $table->enum('bill_sundry_type', ['additive', 'subtractive']);
            $table->decimal('default_value', 15, 3)->default(0);
            $table->enum('bill_sundry_nature', ['tds', 'gst','other']);
            $table->enum('bill_sundry_amount_round_off', ['yes', 'no'])->default('no');
        
            
            $table->enum('purchase_adjust_in_amount', ['yes','no']);
            $table->enum('purchase_account_type', ['specify_account','specify_account_in_voucher'])->nullable();
            $table->foreignId('purchase_account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();
        
            $table->enum('purchase_adjust_in_party_amount', ['yes','no']);
            $table->enum('purchase_party_account_type', ['specify_account','specify_account_in_voucher'])->nullable();
            $table->foreignId('purchase_party_account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();
        
            $table->enum('purchase_post_over_and_above', ['yes','no'])->default('no');
        
            
            $table->enum('sale_adjust_in_amount', ['yes','no']);
            $table->enum('sale_account_type', ['specify_account','specify_account_in_voucher'])->nullable();
            $table->foreignId('sale_account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();
        
            $table->enum('sale_adjust_in_party_amount', ['yes','no']);
            $table->enum('sale_party_account_type', ['specify_account','specify_account_in_voucher'])->nullable();
            $table->foreignId('sale_party_account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();
        
            $table->enum('sale_post_over_and_above', ['yes','no'])->default('no');
        
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();
        
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        
            $table->foreignId('deleted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        
            
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        
            
            $table->unique(['company_id', 'name']);
        });
        
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_sundries');
    }
};
