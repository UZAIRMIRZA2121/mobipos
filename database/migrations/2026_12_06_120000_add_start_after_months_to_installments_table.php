<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * When monthly installments begin, counted from the month the plan was created:
     * 1 = next month, 2 = the month after next. The creation month itself is covered
     * by the down payment. Existing plans keep the old behaviour (1).
     */
    public function up(): void
    {
        Schema::table('installments', function (Blueprint $table) {
            $table->unsignedTinyInteger('start_after_months')->default(1)->after('payment_day');
        });
    }

    public function down(): void
    {
        Schema::table('installments', function (Blueprint $table) {
            $table->dropColumn('start_after_months');
        });
    }
};
