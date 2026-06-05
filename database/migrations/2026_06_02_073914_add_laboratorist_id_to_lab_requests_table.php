<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lab_requests', function (Blueprint $table) {

            $table->foreignId('laboratorist_id')
                ->nullable()
                ->after('doctor_id')
                ->constrained('users')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('lab_requests', function (Blueprint $table) {

            $table->dropForeign(
                ['laboratorist_id']
            );

            $table->dropColumn(
                'laboratorist_id'
            );

        });
    }
};
