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
        Schema::create('visits', function (Blueprint $table) {

            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('appointment_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('visit_code')->unique();

            $table->string('queue_number')->nullable();

            $table->timestamp('visit_date');

            $table->enum('visit_status', [
                'Registered',
                'Waiting Nurse',
                'Waiting Doctor',
                'Lab Requested',
                'Lab Completed',
                'Prescription Ready',
                'Completed',
                'Cancelled'
            ])->default('Registered');

            $table->enum('payment_status', [
                'Pending',
                'Partial',
                'Paid'
            ])->default('Pending');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
