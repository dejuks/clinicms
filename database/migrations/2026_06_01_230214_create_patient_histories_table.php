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
        Schema::create('patient_histories', function ($table) {

            $table->id();

            $table->foreignId('encounter_id')
                ->constrained('encounters')
                ->cascadeOnDelete();

            // HISTORY

            $table->longText('history_notes')->nullable();

            $table->string('allergies')->nullable();

            // EXAMINATION

            $table->text('general_appearance')->nullable();

            $table->text('lymphoglandular_system')->nullable();

            $table->text('respiratory_system')->nullable();

            $table->text('cardiovascular_system')->nullable();

            $table->text('abdomen_pelvis')->nullable();

            $table->text('genitourinary_system')->nullable();

            $table->text('musculoskeletal_system')->nullable();

            $table->text('integumentary_system')->nullable();

            $table->text('nervous_system')->nullable();

            // PLAN

            $table->longText('plan')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_histories');
    }
};
