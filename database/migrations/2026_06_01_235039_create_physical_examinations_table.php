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
        Schema::create('physical_examinations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('encounter_id')
                ->constrained('encounters')
                ->cascadeOnDelete();

            $table->text('general_appearance')->nullable();
            $table->text('heent')->nullable();
            $table->text('cardiovascular')->nullable();
            $table->text('respiratory')->nullable();
            $table->text('abdomen')->nullable();
            $table->text('neurological')->nullable();
            $table->text('musculoskeletal')->nullable();
            $table->text('skin')->nullable();
            $table->longText('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('physical_examinations');
    }
};
