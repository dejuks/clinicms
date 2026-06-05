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
        Schema::create('vitals', function (Blueprint $table) {

            $table->id();

            $table->foreignId('visit_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('nurse_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('temperature', 5, 2)->nullable();

            $table->string('blood_pressure')->nullable();

            $table->string('pulse_rate')->nullable();

            $table->string('respiratory_rate')->nullable();

            $table->decimal('weight', 8, 2)->nullable();

            $table->decimal('height', 8, 2)->nullable();

            $table->decimal('bmi', 8, 2)->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vitals');
    }
};
