<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {

            $table->id();

            // Invoice relationship
            $table->foreignId('invoice_id')
                ->constrained()
                ->cascadeOnDelete();

            // Payment method
            $table->enum('payment_method', [
                'cash',
                'telebirr',
                'bank'
            ]);

            // Amount paid
            $table->decimal('amount', 12, 2);

            // Optional transaction reference (Telebirr / Bank)
            $table->string('transaction_reference')->nullable();

            // IMPORTANT: allow auto timestamp or nullable
            $table->timestamp('payment_date')->nullable();

            // Cashier / receiver
            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // 🔥 IMPORTANT for hospital workflow
            $table->enum('status', ['pending', 'paid', 'failed'])->default('paid');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
