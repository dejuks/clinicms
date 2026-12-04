<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * One-time data fix: ages saved as negative numbers ("-8") were typing mistakes.
 * Keep the number, drop the minus sign; impossible ages (over 130) become empty.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('patients')->where('age', '<', 0)->update(['age' => DB::raw('ABS(age)')]);
        DB::table('patients')->where('age', '>', 130)->update(['age' => null]);
    }

    public function down(): void
    {
        // nothing to undo: the original negative values were mistakes
    }
};
