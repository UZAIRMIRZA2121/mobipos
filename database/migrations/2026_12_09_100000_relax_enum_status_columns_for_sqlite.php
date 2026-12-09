<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * On SQLite, Laravel turns enum() columns into a CHECK constraint, so values the
 * app writes later (installments "Refunded", stock units "lost") are rejected.
 * MySQL already had installments.status widened by an ALTER ... MODIFY statement,
 * so this only runs on SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            return;
        }

        Schema::table('installments', function (Blueprint $table) {
            $table->string('status', 50)->default('Active')->change();
        });

        Schema::table('product_stock_units', function (Blueprint $table) {
            $table->string('status', 50)->default('available')->change();
        });
    }

    public function down(): void
    {
        // Nothing to undo: a plain string column accepts every old enum value.
    }
};
