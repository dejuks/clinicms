<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * services.category is a MySQL ENUM that didn't include 'quick_service',
 * so seeding/saving a quick-service row truncated the value and failed
 * under strict mode ("Data truncated for column 'category'").
 *
 * No doctrine/dbal is installed, so this uses a raw ALTER TABLE
 * (Schema::table(...)->change() would require it) to widen the enum
 * in place - existing rows and their values are untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE services MODIFY category ENUM(
            'registration',
            'laboratory',
            'pharmacy',
            'consultation',
            'radiology',
            'procedure',
            'quick_service',
            'other'
        ) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("UPDATE services SET category = 'other' WHERE category = 'quick_service'");

        DB::statement("ALTER TABLE services MODIFY category ENUM(
            'registration',
            'laboratory',
            'pharmacy',
            'consultation',
            'radiology',
            'procedure',
            'other'
        ) NOT NULL");
    }
};
