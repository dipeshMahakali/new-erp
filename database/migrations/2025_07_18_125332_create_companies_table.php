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
            $table->string('legal_name')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->text('address')->nullable();
            $table->string('cin')->nullable();
            $table->string('it_pan')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('email')->nullable();
            $table->string('gstin')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('industry_type')->nullable();
            $table->string('currency')->default('INR');

            // $table->date('financial_year_start')->nullable();

            $table->enum('type_of_dealer', [
                'regular',
                'composition',
                'unregistered',
                'consumer',
                'overseas',
            ])->nullable();

            $table->enum('is_active', ['active', 'inactive'])->default('active');

            $table->string('bank_acc_no')->nullable();
            $table->string('bank_ifsc_code')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();


            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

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
