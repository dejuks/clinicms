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
        Schema::create('medication_requests', function (Blueprint $table) {

            $table->id();

            $table->foreignId('encounter_id')
                ->nullable()
                ->constrained('encounters')
                ->nullOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('pharmacist_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('cashier_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('total_cost', 12, 2)->default(0);

            $table->enum('status', [
                'pending',      // waiting for cashier payment
                'paid',         // paid, waiting for pharmacy to dispense
                'dispensed',    // fully dispensed by pharmacy
                'cancelled',
            ])->default('pending');

            $table->text('doctor_note')->nullable();

            $table->text('pharmacist_note')->nullable();

            $table->timestamp('requested_at')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamp('dispensed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medication_requests');
    }
};
