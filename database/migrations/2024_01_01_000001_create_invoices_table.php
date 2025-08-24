<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('invoice_number')->unique();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('SAR');
            $table->enum('status', ['scheduled', 'pending', 'processing', 'completed', 'failed', 'overdue', 'cancelled', 'suspended'])->default('suspended');
            $table->timestamp('due_date')->nullable();
            $table->timestamp('scheduled_date')->nullable();
            $table->text('description')->nullable();
            $table->string('recipient_name');
            $table->string('recipient_account');
            $table->string('bank_name');
            $table->string('swift_code')->nullable();
            $table->string('iban')->nullable();
            $table->decimal('processing_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->text('notes')->nullable();
            $table->integer('payment_attempts')->default(0);
            $table->timestamp('last_payment_attempt')->nullable();
            $table->timestamp('next_payment_attempt')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index('invoice_number');
            $table->index('due_date');
            $table->index('scheduled_date');
            $table->index('next_payment_attempt');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
