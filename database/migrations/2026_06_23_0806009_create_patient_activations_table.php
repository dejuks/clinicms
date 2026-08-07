<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_activations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('activation_type', [

                'registration',
                'free_activation',
                'paid_reactivation'

            ]);

            $table->decimal('amount',10,2)
                ->default(0);

            $table->timestamp('activated_at')->nullable();

            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('patient_activations');
    }
};
