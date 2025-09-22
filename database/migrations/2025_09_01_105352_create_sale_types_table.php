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
        Schema::create('sale_types', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
        
            // Fields
            $table->enum('transport_mode', ['road','air','rail','ship'])->default('road');
            $table->integer('distance')->default(0);

            // Foreign keys
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
        
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_types');
    }
};
