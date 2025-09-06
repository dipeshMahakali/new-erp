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
        
            // Location
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->text('address')->nullable();
        
            // Legal & Tax
            $table->string('cin_number', 21)->nullable(); // Company Identification Number
            $table->string('pan_number', 10)->nullable();
            $table->string('gst_number', 15)->nullable();
        
            // Contact
            $table->string('phone_number', 15)->nullable();
            $table->string('email')->nullable();
        
            // Finance
            $table->char('currency', 3)->default('INR');
            $table->enum('type_of_dealer', [
                'regular',
                'composition',
                'unregistered',
                'consumer',
                'overseas',
            ])->nullable();
        
            // Bank
            $table->string('bank_account_number', 30)->nullable();
            $table->string('bank_ifsc', 15)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch_name')->nullable();
        
            // Flags
            $table->boolean('is_active')->default(true);
            $table->boolean('status')->default(true);
        
            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        
            $table->softDeletes();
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
