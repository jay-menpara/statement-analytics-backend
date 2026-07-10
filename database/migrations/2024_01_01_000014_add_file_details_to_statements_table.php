<?php

use App\Enums\StatementStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add original_file_name and file_extension columns to the statements table.
     */
    public function up(): void
    {
        Schema::table('statements', function (Blueprint $table) {
            // Stored (UUID) filename — already exists as file_name
            // We add the original client filename and the extension
            $table->string('original_file_name')->nullable()->after('file_name');
            $table->string('file_extension', 10)->nullable()->after('original_file_name');
        });
    }

    public function down(): void
    {
        Schema::table('statements', function (Blueprint $table) {
            $table->dropColumn(['original_file_name', 'file_extension']);
        });
    }
};
