<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            // 💳 Payment tracking
            $table->timestamp('paid_at')->nullable()->after('payment_status');

            $table->string('payment_method')->nullable()->after('paid_at');

            $table->decimal('paid_amount', 12, 2)->nullable()->after('payment_method');

            $table->string('reference')->nullable()->after('paid_amount');

            $table->foreignId('paid_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('reference');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->dropForeign(['paid_by']);

            $table->dropColumn([
                'paid_at',
                'payment_method',
                'paid_amount',
                'reference',
                'paid_by'
            ]);
        });
    }
};
