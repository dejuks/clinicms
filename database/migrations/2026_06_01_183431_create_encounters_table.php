<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encounters', function(
            Blueprint $table
        ){

            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->constrained('users');

            $table->datetime('visit_date');

            $table->text('chief_complaint')
                ->nullable();

            $table->longText('clinical_note')
                ->nullable();

            $table->string('status')
                ->default('open');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'encounters'
        );
    }
};
