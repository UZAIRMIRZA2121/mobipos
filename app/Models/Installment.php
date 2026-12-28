<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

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
        'start_after_months',
        'interest_percentage',
        'actual_price',
        'status',
        'staff_id',
        'commission_percentage',
        'commission_amount',
        'commission_paid',
        'commission_paid_at',
    ];

    protected $casts = [
        'commission_paid' => 'boolean',
        'commission_paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(InstallmentPayment::class);
    }

    /** If the next month's due date is closer than this many days, suggest starting a month later. */
    public const START_SUGGEST_MIN_DAYS = 20;

    /**
     * Due date of the first monthly installment for a plan created on $createdAt:
     * payment day of the month $startAfterMonths (1 or 2) after the creation month.
     */
    public static function firstDueDateFor($createdAt, $paymentDay, $startAfterMonths = 1): Carbon
    {
        $month = Carbon::parse($createdAt)->startOfMonth()->addMonthsNoOverflow(max(1, min(2, (int) $startAfterMonths)));
        $day = max(1, (int) ($paymentDay ?: 10));

        return $month->setDay(min($day, $month->daysInMonth))->startOfDay();
    }

    /**
     * Auto suggestion for a new plan: start next month, unless that due date is
     * less than START_SUGGEST_MIN_DAYS away (e.g. bought on the 25th with payment day 10).
     */
    public static function suggestStartAfterMonths($createdAt, $paymentDay): int
    {
        $created = Carbon::parse($createdAt)->startOfDay();
        $nextMonthDue = static::firstDueDateFor($created, $paymentDay, 1);

        return $created->diffInDays($nextMonthDue) < static::START_SUGGEST_MIN_DAYS ? 2 : 1;
    }

    /** Normalise a start choice from a request; null when missing or invalid. */
    public static function parseStartAfterMonths($value): ?int
    {
        return in_array((int) $value, [1, 2], true) ? (int) $value : null;
    }

    public function firstDueDate(): Carbon
    {
        return static::firstDueDateFor($this->created_at ?? now(), $this->payment_day, $this->start_after_months ?? 1);
    }

    /**
     * Monthly installments whose due date has already passed but are not (fully) covered
     * by installment_payments. Billing starts on firstDueDate(), then every month on payment_day.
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

        $cursor = $this->firstDueDate()->startOfMonth();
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

    /**
     * Monthly installments whose due date falls within [$start, $end], with how
     * much of each is covered by payments (applied oldest-first). Works for past
     * and future due dates, so it drives a "collection month" report.
     *
     * @return array<int, array{due_date: Carbon, amount: float, paid: float, unpaid: float, is_paid: bool}>
     */
    public function scheduleInRange(Carbon $start, Carbon $end): array
    {
        $monthly = (float) $this->agreed_monthly_amount;
        $financed = max(0, (float) $this->total_amount - (float) $this->down_payment);

        if ($monthly <= 0 || $financed <= 0 || in_array($this->status, ['Refunded', 'Completed'])) {
            return [];
        }

        $paymentDay = $this->payment_day ?? 10;
        $pool = (float) $this->payments->sum('amount');
        $scheduled = 0;
        $result = [];
        $guard = 0;

        $cursor = $this->firstDueDate()->startOfMonth();
        while ($scheduled < $financed - 0.5 && $guard < 600) {
            $guard++;
            $dueDate = $cursor->copy()->setDay(min($paymentDay, $cursor->daysInMonth))->startOfDay();

            $amount = min($monthly, $financed - $scheduled);
            $scheduled += $amount;

            // Apply the oldest payments to this month first.
            $covered = min($pool, $amount);
            $pool -= $covered;

            if ($dueDate->between($start, $end)) {
                $result[] = [
                    'due_date' => $dueDate->copy(),
                    'amount' => round($amount, 2),
                    'paid' => round($covered, 2),
                    'unpaid' => round($amount - $covered, 2),
                    'is_paid' => ($amount - $covered) <= 0.5,
                ];
            }

            if ($dueDate->gt($end)) {
                break; // every later due date is outside the window too
            }

            $cursor->addMonthNoOverflow();
        }

        return $result;
    }
}
