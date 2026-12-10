<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['registry_entries', 'vouchers', 'transfers'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'reversed_at')) {
                    $table->timestamp('reversed_at')->nullable();
                }
                if (!Schema::hasColumn($tableName, 'reversed_by')) {
                    $table->unsignedBigInteger('reversed_by')->nullable();
                }
                if (!Schema::hasColumn($tableName, 'reversal_reason')) {
                    $table->string('reversal_reason', 500)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['registry_entries', 'vouchers', 'transfers'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                foreach (['reversal_reason', 'reversed_by', 'reversed_at'] as $col) {
                    if (Schema::hasColumn($tableName, $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
