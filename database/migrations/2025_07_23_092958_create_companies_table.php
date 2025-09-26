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
            $table->uuid('uuid')->unique();

            $table->string('name');
            $table->string('code', 20)->unique()->nullable();

            $table->string('print_name')->nullable();
            $table->string('legal_name')->nullable();
        
            $table->foreignId('country_id')->constrained('countries')->nullable();
            $table->foreignId('state_id')->constrained('states')->nullable();
            // Location
            $table->text('address')->nullable();
        
            // Legal & Tax
            $table->string('cin_number', 21)->nullable(); // Company Identification Number
            $table->string('pan_number', 10)->nullable();
            $table->string('gst_number', 15)->nullable();
            $table->string('tan_number', 10)->nullable();
    

        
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
        

            $table->boolean('status')->default(true)->comment('Indicates if the Company is active or inactive');
        
            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
        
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
