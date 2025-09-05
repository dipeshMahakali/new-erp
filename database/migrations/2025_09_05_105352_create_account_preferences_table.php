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
        Schema::create('account_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->enum('transport_mode', ['road','air','rail','ship'])->default('road');
            $table->unsignedBigInteger('sale_type_id')->nullable();
            $table->unsignedBigInteger('purchase_type_id')->nullable();
            $table->integer('distance')->nullable();
        
            $table->timestamps();
        
            $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_preferences');
    }
};
