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
        DB::statement("
            ALTER TABLE patient_activations
            MODIFY status ENUM(
                'waiting',
                'nurse_done',
                'doctor_done',
                'completed'
            ) DEFAULT 'waiting'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE patient_activations
            MODIFY status ENUM(
                'waiting'
            ) DEFAULT 'waiting'
        ");
    }
};
