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
        Schema::create('tax_categories', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique(); 
            $table->unsignedBigInteger('company_id');
        
            $table->string('name');
            $table->enum('type', ['services', 'goods'])->default('goods');
        
            $table->decimal('cgst', 5, 2)->default(0);
            $table->decimal('sgst', 5, 2)->default(0);
            $table->decimal('igst', 5, 2)->default(0);
            $table->boolean('is_system')->default(false)->comment('Indicates if the tax category is a system default');
        
            $table->boolean('status')->default(true)->comment('Indicates if the tax category is active or inactive');
            
            $table->softDeletes();
            $table->timestamps();
        
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->unique(['company_id', 'name']);
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_categories');
    }
};
