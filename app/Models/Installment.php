<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Installment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'customer_id',
        'total_amount',
        'down_payment',
        'agreed_monthly_amount',
        'payment_day',
        'interest_percentage',
        'actual_price',
        'status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(InstallmentPayment::class);
    }

    /**
     * Monthly installments whose due date has already passed but are not (fully) covered
     * by installment_payments. Billing starts the month after creation, on payment_day.
     * Payments are applied to the oldest due month first.
     *
     * @return array<int, array{month: string, due_date: \Carbon\Carbon, amount: float, partial: bool}>
     */
    public function unpaidMonths(): array
    {
        $monthly = (float) $this->agreed_monthly_amount;
        $financed = max(0, (float) $this->total_amount - (float) $this->down_payment);

        if ($monthly <= 0 || $financed <= 0 || in_array($this->status, ['Refunded', 'Completed'])) {
            return [];
        }

        $paymentDay = $this->payment_day ?? 10;
        $today = now()->startOfDay();
        $pool = (float) $this->payments->sum('amount');
        $scheduled = 0;
        $unpaid = [];

        $cursor = $this->created_at->copy()->startOfMonth()->addMonthNoOverflow();
        while ($scheduled < $financed - 0.5) {
            $dueDate = $cursor->copy()->setDay(min($paymentDay, $cursor->daysInMonth))->startOfDay();
            if (!$today->gt($dueDate)) {
                break;
            }

            $amount = min($monthly, $financed - $scheduled);
            $scheduled += $amount;

            if ($pool >= $amount - 0.5) {
                $pool -= $amount;
            } else {
                $unpaid[] = [
                    'month' => $dueDate->format('M Y'),
                    'due_date' => $dueDate,
                    'amount' => round($amount - $pool, 2),
                    'partial' => $pool > 0.5,
                ];
                $pool = 0;
            }

            $cursor->addMonthNoOverflow();
        }

        return $unpaid;
    }
}
