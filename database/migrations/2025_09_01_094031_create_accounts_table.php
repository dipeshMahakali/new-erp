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
        
            
        
            $table->unsignedBigInteger('code');
            $table->string('name');
            $table->string('print_name')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();  
            $table->text('address_one')->nullable();
            $table->text('address_two')->nullable();
            $table->string('mobile_number', 15)->nullable();
            $table->string('whatsapp_number', 15)->nullable();
            $table->string('email')->nullable();
            $table->enum('is_billwise', ['yes','no'])->nullable();
            $table->enum('party_type', ['account','supplier','customer','broker'])->default('account');
            $table->foreignId('state_id')->nullable()->constrained('states')->onDelete('cascade');
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('cascade');

            // Basic Flags
            $table->boolean('is_system')->default(false);
            
            // Core Info
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignId('account_group_id')->constrained('account_groups')->onDelete('restrict');
            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
        
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        
            // Unique constraints
            $table->unique(['company_id', 'name','deleted_at']);
            $table->unique(['company_id', 'code','deleted_at']);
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
