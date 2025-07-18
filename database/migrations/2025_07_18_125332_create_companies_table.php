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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('print_name')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->text('address')->nullable();
            $table->string('cin')->nullable();
            $table->string('it_pan')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('email')->nullable();
            $table->string('gstin')->nullable();

            $table->enum('type_of_dealer', [
                'regular',
                'composition',
                'unregistered',
                'consumer',
                'overseas',
            ])->nullable();
            $table->enum('is_active', ['active', 'inactive',])->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
