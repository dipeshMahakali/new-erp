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
        Schema::create('account_year_balances', function (Blueprint $table) {
            $table->id();
    
            // Foreign keys
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            $table->foreignId('financial_year_id')->constrained('financial_years')->onDelete('cascade');
    
            // Contact / address details (optional)
            $table->string('mobile_number', 15)->nullable();
            $table->string('whatsapp_number', 15)->nullable();
            $table->string('email')->nullable();
            $table->text('address_one')->nullable();
            $table->text('address_two')->nullable();
            $table->integer('distance')->default(0);
    
            // Opening & closing balances
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->enum('opening_type', ['D', 'C'])->default('D');
            $table->decimal('closing_balance', 15, 2)->default(0);
            $table->enum('closing_type', ['D', 'C'])->default('D');
    
            $table->timestamps();
    
            
            $table->unique(
                ['company_id', 'account_id', 'financial_year_id'], 
                'uniq_company_account_year'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_contacts');
    }
};
