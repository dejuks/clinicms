<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create(
            'order_sheets',
            function (Blueprint $table) {

                $table->id();

                $table->foreignId(
                    'encounter_id'
                )
                    ->constrained(
                        'encounters'
                    )
                    ->cascadeOnDelete();

                $table->foreignId(
                    'doctor_id'
                )
                    ->constrained(
                        'users'
                    );

                $table->foreignId(
                    'nurse_id'
                )
                    ->nullable()
                    ->constrained(
                        'users'
                    );

                $table->date(
                    'order_date'
                );

                $table->longText(
                    'order_text'
                );

                $table->timestamps();

            });
    }

    public function down()
    {
        Schema::dropIfExists(
            'order_sheets'
        );
    }
};
