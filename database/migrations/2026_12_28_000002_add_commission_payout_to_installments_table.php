<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('installments', function (Blueprint $table) {
            if (!Schema::hasColumn('installments', 'commission_paid')) {
                $table->boolean('commission_paid')->default(false)->after('commission_amount');
            }
            if (!Schema::hasColumn('installments', 'commission_paid_at')) {
                $table->timestamp('commission_paid_at')->nullable()->after('commission_paid');
            }
        });
    }

    public function down(): void
    {
        Schema::table('installments', function (Blueprint $table) {
            if (Schema::hasColumn('installments', 'commission_paid')) {
                $table->dropColumn('commission_paid');
            }
            if (Schema::hasColumn('installments', 'commission_paid_at')) {
                $table->dropColumn('commission_paid_at');
            }
        });
    }
};
