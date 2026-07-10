<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('statement_id')->constrained()->cascadeOnDelete();
            $table->date('transaction_date');
            $table->date('value_date')->nullable();
            $table->text('description')->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->string('cheque_number', 50)->nullable();
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('transaction_type', 50)->nullable(); // debit | credit | reversal etc.
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('merchant_name', 200)->nullable();
            $table->string('location', 200)->nullable();
            $table->json('raw_json')->nullable();
            $table->timestamps();

            $table->index(['statement_id', 'transaction_date']);
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
