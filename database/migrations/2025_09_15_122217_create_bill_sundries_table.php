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
        Schema::create('bill_sundries', function (Blueprint $table) {
            $table->id();
        
            
            $table->string('name'); 
            $table->string('print_name'); 
            
            $table->enum('type', ['addition', 'deduction']); 
        
            
            $table->enum('calculation_method', [
                'fixed',         
                'percentage',    
                'per_quantity',  
                'manual',        
            ])->default('manual');
        
            $table->decimal('default_value', 15, 2)->default(0); 
            $table->boolean('is_taxable')->default(false); 
        
            
            $table->foreignId('ledger_id')
                ->nullable()
                ->constrained('ledgers')
                ->nullOnDelete(); 
        
            $table->boolean('is_active')->default(true); 
        
            $table->timestamps();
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
