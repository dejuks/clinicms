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
        Schema::create('medicines', function (Blueprint $table) {

            $table->id();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('medicine_categories')
                ->nullOnDelete();

            $table->string('medicine_name');

            $table->string('generic_name')->nullable();

            $table->string('barcode')->nullable();

            $table->string('batch_number')->nullable();

            $table->decimal('buying_price', 12, 2)->default(0);

            $table->decimal('selling_price', 12, 2)->default(0);

            $table->integer('stock_quantity')->default(0);

            $table->integer('minimum_stock')->default(0);

            $table->date('expiry_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
