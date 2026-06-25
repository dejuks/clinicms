<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_activations', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Queue Number (first activated = first served)
            |--------------------------------------------------------------------------
            */
            $table->integer('queue_number')
                ->nullable()
                ->after('amount');

            /*
            |--------------------------------------------------------------------------
            | Current Status
            |--------------------------------------------------------------------------
            */
            $table->enum('status', [

                'waiting',
                'serving',
                'completed'

            ])->default('waiting')
                ->after('queue_number');

            /*
            |--------------------------------------------------------------------------
            | Prevent repeated activation
            |--------------------------------------------------------------------------
            */
            $table->boolean('is_current')
                ->default(true)
                ->after('status');

            /*
            |--------------------------------------------------------------------------
            | Who served patient
            |--------------------------------------------------------------------------
            */
            $table->foreignId('served_by')
                ->nullable()
                ->after('is_current')
                ->constrained('users')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('patient_activations', function (Blueprint $table) {

            $table->dropForeign(['served_by']);

            $table->dropColumn([

                'queue_number',
                'status',
                'is_current',
                'served_by'

            ]);
        });
    }
};
