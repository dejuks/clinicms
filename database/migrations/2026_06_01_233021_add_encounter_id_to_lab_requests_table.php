<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table(
            'lab_requests',
            function (Blueprint $table) {

                $table->foreignId(
                    'encounter_id'
                )
                    ->nullable()
                    ->after('id')
                    ->constrained('encounters')
                    ->cascadeOnDelete();

            });
    }

    public function down()
    {
        Schema::table(
            'lab_requests',
            function (Blueprint $table) {

                $table->dropForeign([
                    'encounter_id'
                ]);

                $table->dropColumn(
                    'encounter_id'
                );

            });
    }
};
