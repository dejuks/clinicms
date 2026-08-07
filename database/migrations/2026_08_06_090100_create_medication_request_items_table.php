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
        Schema::create('medication_request_items', function (Blueprint $table) {

            $table->id();

            $table->foreignId('medication_request_id')
                ->constrained('medication_requests')
                ->cascadeOnDelete();

            $table->foreignId('medicine_id')
                ->constrained('medicines')
                ->restrictOnDelete();

            $table->string('dosage')->nullable();       // e.g. "500mg"
            $table->string('frequency')->nullable();    // e.g. "3 times a day"
            $table->string('duration')->nullable();     // e.g. "5 days"

            $table->integer('quantity')->default(1);

            $table->decimal('unit_price', 12, 2)->default(0);

            $table->decimal('total', 12, 2)->default(0);

            $table->text('instructions')->nullable();

            $table->enum('status', [
                'pending',
                'dispensed',
                'out_of_stock',
            ])->default('pending');

            $table->timestamp('dispensed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medication_request_items');
    }
};
