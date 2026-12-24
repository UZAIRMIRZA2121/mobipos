<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track which staff member created a sale, installment or expense.
     * Null means it was created by the store owner (admin) directly.
     */
    public function up(): void
    {
        foreach (['orders', 'installments', 'expenses'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'staff_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->unsignedBigInteger('staff_id')->nullable()->after('user_id');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['orders', 'installments', 'expenses'] as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'staff_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('staff_id');
                });
            }
        }
    }
};
