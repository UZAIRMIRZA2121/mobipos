<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\InstallmentPayment;
use App\Models\CustomerLedger;
use App\Models\CommissionPayout;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InstallmentController extends Controller
{
    public function index(Request $request)
    {
        // When a staff member is logged in (session staff_id is set alongside the
        // owner's auth), they only see the installments assigned to them.
        $staffId = session('staff_id');
        $isStaff = (bool) $staffId;

        $query = Installment::with(['customer', 'order.items.product', 'payments', 'staff'])
            ->where('user_id', Auth::id());

        if ($isStaff) {
            $query->where('staff_id', $staffId);
        }

        $query->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_id', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $all = $query->get();

        // Per-installment profit/cost — used by the table's Profit column and the
        // all-time totals. Attached to each model so the view can read them.
        foreach ($all as $installment) {
            $totalCost = $installment->order ? $installment->order->items->sum(function($item) {
                return $item->buy_price * $item->qty;
            }) : 0;

            // Gross profit is sale minus buy cost. The staff commission is a fixed
            // cost of the deal (earned upfront), so NET profit subtracts it too and
            // every downstream figure (row + period totals) uses the net margin.
            $grossProfit = $installment->total_amount - $totalCost;
            $expectedProfit = $grossProfit - ($installment->commission_amount ?? 0);
            $totalPaid = $installment->down_payment + $installment->payments->sum('amount');
            $profitMargin = $installment->total_amount > 0 ? ($expectedProfit / $installment->total_amount) : 0;

            $installment->cost_total = $totalCost;
            $installment->gross_profit = $grossProfit;
            $installment->profit_margin = $profitMargin;
            $installment->actual_profit = $totalPaid * $profitMargin;
            $installment->pending_profit = $expectedProfit - ($totalPaid * $profitMargin);
            $installment->expected_profit = $expectedProfit;
            $installment->total_paid_calc = $totalPaid;
            $installment->remaining_calc = $installment->total_amount - $totalPaid;
        }

        // The page always shows a collection period. By default that is the
        // current calendar month; the user can pick any custom range.
        $isCustomRange = $request->filled('start_date') && $request->filled('end_date');
        if ($isCustomRange) {
            $rangeStart = $request->input('start_date');
            $rangeEnd = $request->input('end_date');
        } else {
            $rangeStart = now()->startOfMonth()->format('Y-m-d');
            $rangeEnd = now()->endOfMonth()->format('Y-m-d');
        }
        $dateRangeActive = true;

        // Collection-month view: only installments whose monthly instalment is
        // DUE within the period. Figures are for that period's dues.
        $start = \Illuminate\Support\Carbon::parse($rangeStart)->startOfDay();
        $end = \Illuminate\Support\Carbon::parse($rangeEnd)->endOfDay();

        $sumTotalAmount = 0;   // Due this period
        $sumTotalPaid = 0;     // Collected this period
        $sumUnpaidAmount = 0;  // Pending this period
        $sumActualProfit = 0;  // Profit collected this period
        $sumPendingProfit = 0; // Profit pending this period
        $sumInvestment = 0;    // Cost portion of this period's dues
        $countCovered = 0;     // installments with a paid instalment due this period
        $countPending = 0;     // installments with an unpaid instalment due this period

        foreach ($all as $installment) {
            $sched = $installment->scheduleInRange($start, $end);
            if (empty($sched)) {
                continue;
            }

            $dueInPeriod = array_sum(array_column($sched, 'amount'));
            $paidInPeriod = array_sum(array_column($sched, 'paid'));
            $unpaidInPeriod = array_sum(array_column($sched, 'unpaid'));
            $margin = $installment->profit_margin;

            $sumTotalAmount += $dueInPeriod;
            $sumTotalPaid += $paidInPeriod;
            $sumUnpaidAmount += $unpaidInPeriod;
            $sumActualProfit += $paidInPeriod * $margin;
            $sumPendingProfit += $unpaidInPeriod * $margin;
            $sumInvestment += $dueInPeriod * (1 - $margin);

            if ($unpaidInPeriod > 0.5) {
                $countPending++;
            } else {
                $countCovered++;
            }
        }

        // The table always lists every installment (search still applies); only
        // the summary cards + counts above reflect the selected period/month.
        $installments = $all;
        $countDue = $countCovered + $countPending; // installments due this period
        $countTotal = $all->count();               // total records

        // Staff view: their own commission totals (only their installments).
        // "Received" is the sum of payouts recorded against this staff (partial
        // payments allowed), so pending = earned - received.
        $myCommissionTotal = $isStaff ? $all->sum('commission_amount') : 0;
        $myCommissionPaid = $isStaff
            ? (float) CommissionPayout::where('user_id', Auth::id())->where('staff_id', $staffId)->sum('amount')
            : 0;
        $myCommissionPending = max(0, $myCommissionTotal - $myCommissionPaid);

        return view('installments.index', compact(
            'installments', 'sumTotalAmount', 'sumTotalPaid', 'sumUnpaidAmount',
            'sumActualProfit', 'sumPendingProfit', 'sumInvestment',
            'countCovered', 'countPending', 'countDue', 'countTotal',
            'dateRangeActive', 'isCustomRange', 'rangeStart', 'rangeEnd', 'isStaff',
            'myCommissionTotal', 'myCommissionPaid', 'myCommissionPending'
        ));
    }

    /**
     * Per-staff commission report. Each installment carries a fixed commission
     * (percentage x total_amount) credited to its assigned staff. Groups those by
     * staff, with an optional created_at date range.
     */
    public function commissions(Request $request)
    {
        $ownerId = Auth::id();

        // Every commission-bearing installment (all-time) — the earned side, and
        // the per-deal breakdown. Totals/paid/pending are always all-time so the
        // report doubles as a settlement sheet ("what do I still owe each staff").
        $allInst = Installment::with(['staff', 'customer'])
            ->where('user_id', $ownerId)
            ->where('commission_amount', '>', 0)
            ->latest()->get();

        // Partial payouts already made, grouped by staff.
        $payouts = CommissionPayout::where('user_id', $ownerId)
            ->orderByDesc('paid_at')->orderByDesc('id')->get();
        $paidByStaff = [];
        $payoutsByStaff = [];
        foreach ($payouts as $p) {
            $k = $p->staff_id ?: 0;
            $paidByStaff[$k] = ($paidByStaff[$k] ?? 0) + (float) $p->amount;
            $payoutsByStaff[$k][] = $p;
        }

        // Optional date range filters ONLY the per-deal breakdown list, never the
        // settlement totals (which stay all-time).
        $isRange = $request->filled('start_date') && $request->filled('end_date');
        $rangeStart = $isRange ? \Illuminate\Support\Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $rangeEnd = $isRange ? \Illuminate\Support\Carbon::parse($request->input('end_date'))->endOfDay() : null;

        $groups = [];
        foreach ($allInst as $inst) {
            $key = $inst->staff_id ?: 0;
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'staff_id' => $inst->staff_id,
                    'staff_name' => $inst->staff->name ?? 'Owner (unassigned)',
                    'count' => 0,
                    'total_commission' => 0,
                    'paid_commission' => $paidByStaff[$key] ?? 0,
                    'pending_commission' => 0,
                    'total_sales' => 0,
                    'installments' => [],
                    'payouts' => $payoutsByStaff[$key] ?? [],
                ];
            }
            $groups[$key]['count']++;
            $groups[$key]['total_commission'] += $inst->commission_amount;
            $groups[$key]['total_sales'] += $inst->total_amount;

            if (!$isRange || ($inst->created_at >= $rangeStart && $inst->created_at <= $rangeEnd)) {
                $groups[$key]['installments'][] = $inst;
            }
        }

        foreach ($groups as $key => &$g) {
            $g['pending_commission'] = max(0, $g['total_commission'] - $g['paid_commission']);
        }
        unset($g);

        // Most pending first — the staff still owed the most sits at the top.
        uasort($groups, fn ($a, $b) => $b['pending_commission'] <=> $a['pending_commission']);

        $grandTotal = array_sum(array_column($groups, 'total_commission'));
        $grandPaid = array_sum(array_column($groups, 'paid_commission'));
        $grandPending = array_sum(array_column($groups, 'pending_commission'));

        return view('installments.commissions', [
            'groups' => $groups,
            'grandTotal' => $grandTotal,
            'grandPaid' => $grandPaid,
            'grandPending' => $grandPending,
            'isRange' => $isRange,
            'startDate' => $request->input('start_date'),
            'endDate' => $request->input('end_date'),
        ]);
    }

    /**
     * Record a (partial or full) commission payment to a staff member. Payments
     * go against the staff's running balance, capped so the total paid never
     * exceeds the total commission earned.
     */
    public function storePayout(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'paid_at' => 'nullable|date',
            'note' => 'nullable|string|max:255',
        ]);

        $ownerId = Auth::id();

        if (!Staff::where('user_id', $ownerId)->where('id', $request->staff_id)->exists()) {
            return back()->with('error', 'Invalid staff member.');
        }

        $earned = (float) Installment::where('user_id', $ownerId)
            ->where('staff_id', $request->staff_id)->sum('commission_amount');
        $paid = (float) CommissionPayout::where('user_id', $ownerId)
            ->where('staff_id', $request->staff_id)->sum('amount');
        $pending = $earned - $paid;

        $amount = round((float) $request->amount, 2);
        if ($amount > $pending + 0.01) {
            return back()->with('error', 'Amount (PKR ' . number_format($amount, 2)
                . ') is more than the pending commission (PKR ' . number_format(max(0, $pending), 2) . ').');
        }

        CommissionPayout::create([
            'user_id' => $ownerId,
            'staff_id' => $request->staff_id,
            'amount' => $amount,
            'note' => $request->note,
            'paid_at' => $request->paid_at ?: now(),
        ]);

        return back()->with('success', 'Payment of PKR ' . number_format($amount, 2) . ' recorded.');
    }

    /**
     * Remove a commission payout entry (undo a mistaken payment).
     */
    public function destroyPayout($id)
    {
        $payout = CommissionPayout::where('user_id', Auth::id())->findOrFail($id);
        $amount = $payout->amount;
        $payout->delete();

        return back()->with('success', 'Payment entry of PKR ' . number_format($amount, 2) . ' removed.');
    }

    public function show($id)
    {
        $installment = Installment::with(['customer', 'order.items.product', 'payments'])->where('user_id', Auth::id())->findOrFail($id);
        
        $totalPaid = $installment->down_payment + $installment->payments->sum('amount');
        $remaining = $installment->total_amount - $totalPaid;
        $unpaidMonths = $remaining > 0 ? $installment->unpaidMonths() : [];

        return view('installments.show', compact('installment', 'totalPaid', 'remaining', 'unpaidMonths'));
    }

    public function addPayment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        $installment = Installment::where('user_id', Auth::id())->findOrFail($id);

        if ($installment->status === 'Refunded') {
            return redirect()->back()->with('error', 'Cannot add payment to a refunded installment plan.');
        }

        try {
            DB::beginTransaction();

            $payment = InstallmentPayment::create([
                'installment_id' => $installment->id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            // Check if fully paid
            $totalPaid = $installment->down_payment + $installment->payments()->sum('amount');
            
            if ($totalPaid >= $installment->total_amount) {
                $installment->update(['status' => 'Completed']);
            }

            DB::commit();

            if ($installment->customer && !empty($installment->customer->phone)) {
                $remaining = max(0, $installment->total_amount - $totalPaid);
                $msg = "Hello {$installment->customer->name}, we have received your installment payment of PKR {$request->amount} for Order #{$installment->order_id}.\n";
                $msg .= "Remaining Balance: PKR {$remaining}\n";
                $msg .= "Thank you!";
                \App\Services\UltramsgService::sendMessage(Auth::id(), $installment->customer->phone, $msg);
            }

            return redirect()->route('shop.installments.show', $installment->id)
                ->with('success', 'Payment added successfully.')
                ->with('print_payment_id', $payment->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error adding payment: ' . $e->getMessage());
        }
    }

    public function print($id)
    {
        $installment = Installment::with(['customer', 'order.items.product', 'payments'])->where('user_id', Auth::id())->findOrFail($id);
        
        $totalPaid = $installment->down_payment + $installment->payments->sum('amount');
        $remaining = $installment->total_amount - $totalPaid;
        
        $printSettings = \App\Models\InvoiceSetting::where('user_id', Auth::id())->first();
        $storeSetting = \App\Models\StoreSetting::where('user_id', Auth::id())->first();
        
        return view('installments.print', compact('installment', 'totalPaid', 'remaining', 'printSettings', 'storeSetting'));
    }

    public function printPayment($paymentId)
    {
        $payment = InstallmentPayment::findOrFail($paymentId);
        $installment = Installment::with(['customer', 'order.items.product', 'payments'])->where('user_id', Auth::id())->findOrFail($payment->installment_id);
        
        $totalPaid = $installment->down_payment + $installment->payments->sum('amount');
        $remaining = max(0, $installment->total_amount - $totalPaid);
        
        $printSettings = \App\Models\InvoiceSetting::where('user_id', Auth::id())->first();
        $storeSetting = \App\Models\StoreSetting::where('user_id', Auth::id())->first();
        
        return view('installments.print_payment', compact('payment', 'installment', 'totalPaid', 'remaining', 'printSettings', 'storeSetting'));
    }

    public function update(Request $request, $id)
    {
        $installment = Installment::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'interest_percentage' => 'required|numeric|min:0',
            'installment_months' => 'required|integer|min:1',
            'payment_day' => 'required|integer|min:1|max:31',
            'start_after_months' => 'nullable|integer|in:1,2'
        ]);

        $basePrice = $request->has('actual_price') ? (float) $request->actual_price : (float) $installment->actual_price;
        $interest = $request->interest_percentage;
        $total = $request->has('total_amount') ? $request->total_amount : ($basePrice + ($basePrice * ($interest / 100)));
        
        $totalPaid = $installment->down_payment + $installment->payments()->sum('amount');
        $remainingForInstallments = $total - $installment->down_payment;
        
        if ($remainingForInstallments < 0) {
            $remainingForInstallments = 0;
        }

        $monthlyAmount = $remainingForInstallments / $request->installment_months;

        $installment->update(array_filter([
            'interest_percentage' => $interest,
            'actual_price' => $basePrice,
            'total_amount' => $total,
            'agreed_monthly_amount' => $monthlyAmount,
            'payment_day' => $request->payment_day,
            'start_after_months' => Installment::parseStartAfterMonths($request->start_after_months),
        ], fn ($value) => $value !== null));

        // "Assign To" + commission (handled apart from array_filter so that
        // selecting the Owner clears staff_id to null). Commission is a per-deal
        // percentage of the PROFIT (markup) = total - base, recomputed server-side.
        $assignStaffId = $request->input('assign_staff_id') ?: null;
        if ($assignStaffId && !\App\Models\Staff::where('user_id', Auth::id())->where('id', $assignStaffId)->exists()) {
            $assignStaffId = null;
        }
        $commissionPct = max(0, (float) $request->input('commission_percentage', 0));
        $commissionProfit = max(0, (float) $total - (float) $basePrice);
        $installment->update([
            'staff_id' => $assignStaffId,
            'commission_percentage' => $commissionPct,
            'commission_amount' => round($commissionProfit * $commissionPct / 100, 2),
        ]);

        if ($installment->order) {
            $installment->order->update([
                'total' => $total,
                'due_amount' => max(0, $total - $totalPaid),
                'installment_months' => $request->installment_months,
                'installment_monthly_amount' => $monthlyAmount,
                'installment_interest_percentage' => $interest,
                'installment_payment_day' => $request->payment_day,
                'installment_calculation_method' => $request->calculation_method ?? 'method1'
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Installment updated successfully']);
    }

    public function updatePayment(Request $request, $paymentId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $payment = InstallmentPayment::findOrFail($paymentId);
        $installment = Installment::where('user_id', Auth::id())->findOrFail($payment->installment_id);

        try {
            DB::beginTransaction();

            $oldAmount = $payment->amount;
            $newAmount = $request->amount;
            $difference = $newAmount - $oldAmount;

            $payment->update([
                'amount' => $newAmount,
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
            ]);

            // Update status
            $totalPaid = $installment->down_payment + $installment->payments()->sum('amount');
            if ($totalPaid >= $installment->total_amount) {
                $installment->update(['status' => 'Completed']);
            } else {
                $installment->update(['status' => 'Active']);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Payment updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroyPayment($paymentId)
    {
        $payment = InstallmentPayment::findOrFail($paymentId);
        $installment = Installment::where('user_id', Auth::id())->findOrFail($payment->installment_id);

        try {
            DB::beginTransaction();

            $amount = $payment->amount;

            $payment->delete();

            // Update status
            $totalPaid = $installment->down_payment + $installment->payments()->sum('amount');
            if ($totalPaid < $installment->total_amount) {
                $installment->update(['status' => 'Active']);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Payment reversed successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
