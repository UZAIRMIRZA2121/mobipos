<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Staff commission on an installment deal. The percentage is entered per
     * installment (it varies per deal) and the amount is percentage x total_amount,
     * fixed when the plan is created. staff_id (added earlier) names who earns it.
     */
    public function up(): void
    {
        if (Schema::hasTable('installments')) {
            Schema::table('installments', function (Blueprint $table) {
                if (!Schema::hasColumn('installments', 'commission_percentage')) {
                    $table->decimal('commission_percentage', 8, 2)->default(0)->after('staff_id');
                }
                if (!Schema::hasColumn('installments', 'commission_amount')) {
                    $table->decimal('commission_amount', 12, 2)->default(0)->after('commission_percentage');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('installments')) {
            Schema::table('installments', function (Blueprint $table) {
                foreach (['commission_percentage', 'commission_amount'] as $col) {
                    if (Schema::hasColumn('installments', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
