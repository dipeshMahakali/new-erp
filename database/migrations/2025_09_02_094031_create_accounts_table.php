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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            // Core Info
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('account_group_id');
            $table->unsignedBigInteger('code');
            $table->string('name');
            $table->string('alias')->nullable();
            $table->string('print_name')->nullable();

            // Basic Flags
            $table->boolean('is_billwise')->default(false);
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->softDeletes();
            $table->timestamps();

            // FKs
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('account_group_id')->references('id')->on('account_groups')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['company_id', 'name']);
            $table->unique(['company_id', 'code']);
            
            // $table->id();
            // $table->uuid('uuid')->unique();

            // // General Info
            // $table->unsignedBigInteger('company_id');
            // $table->string('name');
            // $table->string('alias')->nullable();
            // $table->string('print_name')->nullable();
            // $table->unsignedBigInteger('account_group_id');
            // $table->unsignedBigInteger('code')->unique();

            // // Bill by bill
            // $table->boolean('is_billwise')
            // ->default(false)
            // ->comment('Indicates if bill-wise accounting is enabled');

            // // Bank Details
            // $table->string('beneficiary_name')->nullable();
            // $table->string('bank_name')->nullable();
            // $table->string('bank_branch_name')->nullable();  
            // $table->string('bank_account_number', 30)->nullable(); 
            // $table->string('bank_ifsc', 15)->nullable();    
            // $table->enum('bank_account_type', [
            //     'saving',        // Savings Account
            //     'current',       // Current Account
            //     'od',            // Overdraft Account
            //     'fd',            // Fixed Deposit Account
            //     'rd',            // Recurring Deposit Account
            //     'cc',            // Cash Credit Account
            //     'nro',           // Non-Resident Ordinary
            //     'nre',           // Non-Resident External
            //     'fcnr',          // Foreign Currency Non-Resident
            //     'ppf',           // Public Provident Fund
            //     'escrow',        // Escrow Account
            //     'loan',          // Loan Account
            //     'salary',        // Salary Account
            //     'demat',         // Demat Account
            // ])->nullable();

            // // GST & Dealer Info
            // $table->enum('type_of_dealer', ['registered', 'unregistered', 'composition', 'uni_holder'])->default('registered');
            // $table->enum('filing_frequency', ['not_known', 'monthly', 'quarterly'])->default('not_known');
            // $table->enum('transport_mode', ['road', 'air', 'rail', 'ship'])->default('road');
            // $table->unsignedBigInteger('sale_type_id')->nullable()->comment('Default Sale Type Id');
            // $table->unsignedBigInteger('purchase_type_id')->nullable()->comment('Default Purchase Type Id');

            // // Legal IDs
            // $table->string('gst_number', 15)->nullable();
            // $table->string('tin_number', 15)->nullable();
            // $table->string('pan_number', 10)->nullable();


            // // Contact
            // $table->string('pin_code', 10)->nullable();
            // $table->string('mobile_number', 15)->nullable();
            // $table->string('whatsapp_number', 15)->nullable();
            // $table->string('email')->nullable();
            // $table->text('address')->nullable();
            // $table->integer('distance')->default(0);

            // // Location
            // $table->unsignedBigInteger('country_id');
            // $table->unsignedBigInteger('state_id');

            // // Flags
            // $table->boolean('is_system')->default(false)->comment('System default account');
            // $table->boolean('is_active')->default(true)->comment('Account active or inactive');

            // // Auditing
            // $table->unsignedBigInteger('created_by')->nullable();
            // $table->unsignedBigInteger('updated_by')->nullable();
            // $table->unsignedBigInteger('deleted_by')->nullable();

            // //gst detail
            // $table->enum('gst_type', ['gst_not_applicable', 'gst_applicable', 'non_gst'])->default('gst_not_applicable');
            // $table->unsignedBigInteger('tax_category')->nullable();
            // $table->string('hsn_sac_code')->nullable();
            // $table->enum('itc_eligibility', ['input_goods', 'input_service', 'capital_goods','none'])->default('none');
            // $table->enum('rcm_nature', ['compulsory', 'service_import', 'based_on_daily_limit','not_applicable'])->default('not_applicable');

            // $table->softDeletes();
            // $table->timestamps();

            // // Foreign Keys
            // $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            // $table->foreign('tax_category')->references('id')->on('tax_categories')->onDelete('cascade');
            // $table->foreign('account_group_id')->references('id')->on('account_groups')->onDelete('restrict');
            // $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
