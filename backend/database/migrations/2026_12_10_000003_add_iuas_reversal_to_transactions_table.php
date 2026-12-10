<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transactions')) {
            return;
        }
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'reversed_at')) {
                $table->timestamp('reversed_at')->nullable();
            }
            if (!Schema::hasColumn('transactions', 'reversed_by')) {
                $table->unsignedBigInteger('reversed_by')->nullable();
            }
            if (!Schema::hasColumn('transactions', 'reversal_reason')) {
                $table->string('reversal_reason', 500)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('transactions')) {
            return;
        }
        Schema::table('transactions', function (Blueprint $table) {
            foreach (['reversal_reason', 'reversed_by', 'reversed_at'] as $col) {
                if (Schema::hasColumn('transactions', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
