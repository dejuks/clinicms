<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'order_sheets',
            function (Blueprint $table) {

                $table->decimal(
                    'amount',
                    10,
                    2
                )
                    ->nullable()
                    ->after('order_text');

                $table->decimal(
                    'paid_amount',
                    10,
                    2
                )
                    ->nullable()
                    ->after('amount');

                $table->decimal(
                    'balance',
                    10,
                    2
                )
                    ->nullable()
                    ->after('paid_amount');

                $table->enum(
                    'payment_status',
                    [
                        'unpaid',
                        'partial',
                        'paid'
                    ]
                )
                    ->nullable()
                    ->after('balance');

                $table->enum(
                    'status',
                    [
                        'pending',
                        'assigned',
                        'in_progress',
                        'completed',
                        'cancelled'
                    ]
                )
                    ->nullable()
                    ->after('payment_status');

                $table->foreignId(
                    'completed_by'
                )
                    ->nullable()
                    ->after('status')
                    ->constrained('users')
                    ->nullOnDelete();

                $table->timestamp(
                    'completed_at'
                )
                    ->nullable()
                    ->after('completed_by');
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'order_sheets',
            function (Blueprint $table) {

                $table->dropForeign([
                    'completed_by'
                ]);

                $table->dropColumn([

                    'amount',
                    'paid_amount',
                    'balance',
                    'payment_status',
                    'status',
                    'completed_by',
                    'completed_at'

                ]);
            }
        );
    }
};
