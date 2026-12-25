<?php

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Quick / counter services now reach the staff who do them:
 *  - services.served_by  : 'nurse' or 'laboratory' (who does this counter service)
 *  - invoice_items.done_at / done_by : when the nurse / lab finished it
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('services', 'served_by')) {
            Schema::table('services', function (Blueprint $table) {
                $table->string('served_by', 20)->nullable()->after('category');
            });
        }

        if (! Schema::hasColumn('invoice_items', 'done_at')) {
            Schema::table('invoice_items', function (Blueprint $table) {
                $table->timestamp('done_at')->nullable();
                $table->unsignedBigInteger('done_by')->nullable();
            });
        }

        // first guess for the existing counter services (admin can change it in Services)
        foreach (DB::table('services')->where('category', 'quick_service')->whereNull('served_by')->get() as $s) {
            DB::table('services')->where('id', $s->id)->update(['served_by' => Service::guessServedBy($s->name)]);
        }

        // sales made before this change are not shown as "waiting"
        DB::table('invoice_items')
            ->whereIn('invoice_id', DB::table('invoices')->where('source', 'quick_service')->select('id'))
            ->whereNull('done_at')
            ->update(['done_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('invoice_items', 'done_at')) {
            Schema::table('invoice_items', function (Blueprint $table) {
                $table->dropColumn(['done_at', 'done_by']);
            });
        }
        if (Schema::hasColumn('services', 'served_by')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropColumn('served_by');
            });
        }
    }
};
