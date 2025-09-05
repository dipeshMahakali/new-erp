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
        Schema::create('account_tax_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->enum('type_of_dealer', ['registered','unregistered','composition','uni_holder'])->default('registered');
            $table->enum('filing_frequency', ['not_known','monthly','quarterly'])->default('not_known');
            $table->string('gst_number', 15)->nullable();
            $table->string('tin_number', 15)->nullable();
            $table->string('pan_number', 10)->nullable();
        
            $table->enum('gst_type', ['gst_not_applicable','gst_applicable','non_gst'])->default('gst_not_applicable');
            $table->unsignedBigInteger('tax_category')->nullable();
            $table->string('hsn_sac_code')->nullable();
            $table->enum('itc_eligibility', ['input_goods','input_service','capital_goods','none'])->default('none');
            $table->enum('rcm_nature', ['compulsory','service_import','based_on_daily_limit','not_applicable'])->default('not_applicable');
        
            $table->timestamps();
        
            $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
            $table->foreign('tax_category')->references('id')->on('tax_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_tax_details');
    }
};
