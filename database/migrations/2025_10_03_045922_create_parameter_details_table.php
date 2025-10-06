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
        Schema::create('parameter_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parameter_id')->constrained('dairy_parameters')->onDelete('cascade');
            $table->double('from')->default(0.00);
            $table->double('to')->default(0.00);
            $table->double('difference')->default(0.00);
            $table->double('rebate')->default(0.00);
            $table->double('premium')->default(0.00);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameter_details');
    }
};
