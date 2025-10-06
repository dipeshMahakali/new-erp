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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('voucher_type_id')->constrained()->onDelete('cascade');

            $table->bigInteger('voucher_serial'); // numeric, auto-increment logic
            $table->string('voucher_number')->unique(); // formatted like INV-2025-0001

            $table->date('voucher_date');
            $table->string('reference')->nullable();
            $table->decimal('total_amount', 15, 2)->nullable();
            
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->unique(
                ['company_id', 'voucher_number','deleted_at'], 
                'uniq_company_voucher_number',
            );
            
            $table->unique(
                ['company_id', 'voucher_type_id', 'voucher_serial', 'deleted_at'], 
                'uniq_company_voucher_type_serial'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
