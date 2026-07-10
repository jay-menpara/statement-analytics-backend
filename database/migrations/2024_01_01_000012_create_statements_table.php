<?php

use App\Enums\StatementStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statements', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bank_id')->nullable()->constrained()->nullOnDelete();
            $table->string('statement_name');
            $table->unsignedTinyInteger('statement_month')->nullable(); // 1-12
            $table->unsignedSmallInteger('statement_year')->nullable();
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->decimal('closing_balance', 15, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->string('password')->nullable();       // encrypted PDF password
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->string('status', 20)->default(StatementStatus::Uploaded->value);
            $table->unsignedInteger('total_transactions')->default(0);
            $table->timestamp('parsed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('uuid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statements');
    }
};
