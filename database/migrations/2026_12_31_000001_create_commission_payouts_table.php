<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Records partial (or full) commission payments made to a staff member.
     * A staff's total commission is the sum of commission_amount on their
     * installments (earned upfront); payouts here are the money actually given,
     * so pending = earned - sum(payouts). Payments are against the staff's
     * running balance, not tied to a single installment.
     */
    public function up(): void
    {
        if (Schema::hasTable('commission_payouts')) {
            return;
        }

        Schema::create('commission_payouts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');   // shop owner
            $table->unsignedBigInteger('staff_id');  // staff being paid
            $table->decimal('amount', 12, 2);
            $table->string('note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'staff_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_payouts');
    }
};
