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
        Schema::create('tds_categories', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
            $table->string('section')->unique();
            $table->string('category_name');
            $table->text('description')->nullable();
            $table->decimal('rate', 5, 2)->nullable();
            $table->enum('type', ['tds', 'tcs', 'higher'])->default('tds');
            $table->string('applicable_to')->nullable(); // Individual, Company, Both

            // Core Info
            $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();

            // Unique constraints
            $table->unique(['company_id', 'category_name', 'deleted_at']);
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tds_categories');
    }
};
