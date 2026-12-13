<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds what's needed for walk-in "quick / counter service" sales
     * (cashier sells a service directly - BP check, wound care, an
     * injection, etc. - with no patient registration and no doctor
     * visit involved), and tags every invoice with where it came from
     * so the admin dashboard can show quick-service revenue on its
     * own line.
     *
     * This project does not have doctrine/dbal installed, so this
     * migration avoids Schema::table(...)->change() (which requires
     * it) and instead drops/re-adds the foreign key and uses a plain
     * ALTER TABLE to relax patient_id to nullable.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('source')->nullable()->after('payment_status');
            $table->string('walk_in_name')->nullable()->after('source');
        });

        // Backfill existing rows so old data reads as 'registration'
        // by default (reactivation invoices are already tagged by the
        // reference column, but 'source' makes it explicit going
        // forward).
        DB::table('invoices')->whereNull('source')->update(['source' => 'registration']);

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
        });

        DB::statement('ALTER TABLE invoices MODIFY patient_id BIGINT UNSIGNED NULL');

        Schema::table('invoices', function (Blueprint $table) {
            $table->foreign('patient_id')->references('id')->on('patients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
        });

        // Any walk-in invoices (patient_id null) can't survive going
        // back to a NOT NULL column - remove them before reverting.
        DB::table('invoices')->whereNull('patient_id')->delete();

        DB::statement('ALTER TABLE invoices MODIFY patient_id BIGINT UNSIGNED NOT NULL');

        Schema::table('invoices', function (Blueprint $table) {
            $table->foreign('patient_id')->references('id')->on('patients')->cascadeOnDelete();
            $table->dropColumn(['source', 'walk_in_name']);
        });
    }
};
