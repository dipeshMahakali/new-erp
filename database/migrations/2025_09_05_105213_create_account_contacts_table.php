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
        Schema::create('account_contacts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->string('pin_code', 10)->nullable();
            $table->string('mobile_number', 15)->nullable();
            $table->string('whatsapp_number', 15)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->integer('distance')->default(0);
        
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('state_id');
        
            $table->timestamps();
        
            $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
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
