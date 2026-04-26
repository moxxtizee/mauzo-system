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
        if (Schema::hasTable('capital')) {
            Schema::rename('capital', 'capitals');
            
            // Adjust precision if needed (SQLite doesn't support easy column modification, 
            // but we can ensure the table exists with correct fields if starting fresh)
        }

        if (!Schema::hasTable('capitals')) {
            Schema::create('capitals', function (Blueprint $table) {
                $table->id();
                $table->decimal('amount', 12, 2);
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        // Ensure sales and expenses also exist as requested
        if (!Schema::hasTable('sales')) {
            Schema::create('sales', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->nullable();
                $table->integer('quantity')->default(0);
                $table->decimal('total_price', 12, 2)->default(0);
                $table->decimal('profit', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('expenses')) {
            Schema::create('expenses', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->decimal('amount', 12, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed for this fix migration as it's ensuring state
    }
};
