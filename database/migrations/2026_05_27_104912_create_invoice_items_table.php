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
            Schema::create('invoice_items', function (Blueprint $table) {

                $table->id();

                // invoice relationship
                $table->foreignId('invoice_id')
                    ->constrained()
                    ->cascadeOnDelete();

                // service (lab, registration, pharmacy etc.)
                $table->foreignId('service_id')
                    ->constrained()
                    ->cascadeOnDelete();

                $table->integer('quantity')->default(1);

                $table->decimal('unit_price', 12, 2);

                $table->decimal('total', 12, 2);

                $table->text('note')->nullable();

                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
