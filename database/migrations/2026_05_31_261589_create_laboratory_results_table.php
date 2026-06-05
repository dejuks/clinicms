<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratory_results', function (Blueprint $table) {

            $table->id();

            $table->foreignId('lab_request_id')
                ->constrained('lab_requests')
                ->cascadeOnDelete();

            $table->foreignId('lab_request_item_id')
                ->constrained('lab_request_items')
                ->cascadeOnDelete();

            $table->foreignId('performed_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->longText('result');

            $table->string('unit')->nullable();

            $table->string('reference_range')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamp('result_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratory_results');
    }
};
