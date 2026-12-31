@extends('layouts.app')

@section('content')
<link href="{{ asset('assets/css/tom-select.css') }}" rel="stylesheet">
<script src="{{ asset('assets/js/tom-select.complete.min.js') }}"></script>
<style>
  .ts-control { border-radius: 8px; border: 1px solid var(--border); padding: 8px 12px; font-size: 14px; min-height: 42px; background: #fff; }
  .ts-control > input { font-family: inherit; font-size: 14px; }
  .ts-dropdown { border-radius: 8px; border: 1px solid var(--border); box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 4px; }
  .ts-dropdown .option { padding: 10px 12px; }
  .ts-dropdown .active { background-color: #f3f4f6; color: var(--text); }
  .tom-select-wrap { flex: 1; }
</style>
<main class="page-content">
<div class="page" id="page-installments" style="padding: 20px; overflow-y: auto;">

    <style>
        .summary-flex-row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -10px;
            margin-left: -10px;
            margin-bottom: 20px;
        }
        .summary-col {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
            padding-right: 10px;
            padding-left: 10px;
            margin-bottom: 15px;
        }
        /* Bottom row: four boxes in a single row on desktop */
        .summary-col-4 {
            flex: 0 0 25%;
            max-width: 25%;
            padding-right: 10px;
            padding-left: 10px;
            margin-bottom: 15px;
        }
        /* Compact the four-up cards so the amount stays on one line */
        .summary-col-4 .card { padding: 16px !important; gap: 12px !important; }
        .summary-col-4 .card > div:first-child { width: 44px !important; height: 44px !important; }
        .summary-col-4 .card > div:last-child { min-width: 0; }
        .summary-col-4 .card h4 { font-size: 16px !important; }
        @media (max-width: 992px) {
            .summary-col { flex: 0 0 50%; max-width: 50%; }
            .summary-col-4 { flex: 0 0 50%; max-width: 50%; }
        }
        @media (max-width: 576px) {
            .summary-col { flex: 0 0 100%; max-width: 100%; }
            .summary-col-4 { flex: 0 0 100%; max-width: 100%; }
        }
    </style>

    <!-- Summary Cards -->
    <div class="summary-flex-row">
        <!-- Card 1 -->
        <div class="summary-col">
            <div class="card h-100" style="border-radius: 12px; padding: 20px; display:flex; flex-direction:row; align-items:center; gap:15px; border:none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #dcfce7; color: #166534; display:flex; justify-content:center; align-items:center; font-size: 24px; font-weight:bold; flex-shrink: 0;">
                    $
                </div>
                <div>
                    <h4 style="margin:0; font-size: 18px; font-weight:700; color: #111827;">PKR {{ number_format($sumTotalAmount, 2) }}</h4>
                    <p style="margin:0; font-size: 13px; color: #6b7280;">{{ $dateRangeActive ? 'Due This Period' : 'Total Amount' }}</p>
                </div>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="summary-col">
            <div class="card h-100" style="border-radius: 12px; padding: 20px; display:flex; flex-direction:row; align-items:center; gap:15px; border:none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #ffedd5; color: #c2410c; display:flex; justify-content:center; align-items:center; font-size: 24px; font-weight:bold; flex-shrink: 0;">
                    $
                </div>
                <div>
                    <h4 style="margin:0; font-size: 18px; font-weight:700; color: #111827;">PKR {{ number_format($sumTotalPaid, 2) }}</h4>
                    <p style="margin:0; font-size: 13px; color: #6b7280;">{{ $dateRangeActive ? 'Collected This Period' : 'Total Paid' }}</p>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="summary-col">
            <div class="card h-100" style="border-radius: 12px; padding: 20px; display:flex; flex-direction:row; align-items:center; gap:15px; border:none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #ccfbf1; color: #0f766e; display:flex; justify-content:center; align-items:center; font-size: 24px; font-weight:bold; flex-shrink: 0;">
                    $
                </div>
                <div>
                    <h4 style="margin:0; font-size: 18px; font-weight:700; color: #111827;">PKR {{ number_format($sumUnpaidAmount, 2) }}</h4>
                    <p style="margin:0; font-size: 13px; color: #6b7280;">{{ $dateRangeActive ? 'Pending This Period' : 'Unpaid Amount' }}</p>
                </div>
            </div>
        </div>

        @unless($isStaff)
        <!-- Card 4 -->
        <div class="summary-col-4">
            <div class="card h-100" style="border-radius: 12px; padding: 20px; display:flex; flex-direction:row; align-items:center; gap:15px; border:none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #e0e7ff; color: #4338ca; display:flex; justify-content:center; align-items:center; font-size: 24px; font-weight:bold; flex-shrink: 0;">
                    $
                </div>
                <div>
                    <h4 style="margin:0; font-size: 18px; font-weight:700; color: #111827;">PKR {{ number_format($sumActualProfit ?? 0, 2) }}</h4>
                    <p style="margin:0; font-size: 13px; color: #6b7280;">{{ $dateRangeActive ? 'Profit Collected' : 'Actual Profit' }}</p>
                </div>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="summary-col-4">
            <div class="card h-100" style="border-radius: 12px; padding: 20px; display:flex; flex-direction:row; align-items:center; gap:15px; border:none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #fce7f3; color: #be185d; display:flex; justify-content:center; align-items:center; font-size: 24px; font-weight:bold; flex-shrink: 0;">
                    $
                </div>
                <div>
                    <h4 style="margin:0; font-size: 18px; font-weight:700; color: #111827;">PKR {{ number_format($sumPendingProfit ?? 0, 2) }}</h4>
                    <p style="margin:0; font-size: 13px; color: #6b7280;">{{ $dateRangeActive ? 'Profit Pending' : 'Pending Profit' }}</p>
                </div>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="summary-col-4">
            <div class="card h-100" style="border-radius: 12px; padding: 20px; display:flex; flex-direction:row; align-items:center; gap:15px; border:none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #fef9c3; color: #a16207; display:flex; justify-content:center; align-items:center; font-size: 24px; font-weight:bold; flex-shrink: 0;">
                    $
                </div>
                <div>
                    <h4 style="margin:0; font-size: 18px; font-weight:700; color: #111827;">PKR {{ number_format(($sumActualProfit ?? 0) + ($sumPendingProfit ?? 0), 2) }}</h4>
                    <p style="margin:0; font-size: 13px; color: #6b7280;">{{ $dateRangeActive ? 'Profit (This Period)' : 'Total Profit' }}</p>
                </div>
            </div>
        </div>

        <!-- Card 7 -->
        <div class="summary-col-4">
            <div class="card h-100" style="border-radius: 12px; padding: 20px; display:flex; flex-direction:row; align-items:center; gap:15px; border:none; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="width: 50px; height: 50px; border-radius: 12px; background: #e0f2fe; color: #0369a1; display:flex; justify-content:center; align-items:center; flex-shrink: 0;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <div>
                    <h4 style="margin:0; font-size: 18px; font-weight:700; color: #111827;">PKR {{ number_format($sumInvestment ?? 0, 2) }}</h4>
                    <p style="margin:0; font-size: 13px; color: #6b7280;">{{ $dateRangeActive ? 'Investment (This Period)' : 'Total Investment' }}</p>
                </div>
            </div>
        </div>
        @endunless
    </div>

    @if($isStaff)
    <!-- Staff: my own commission summary (only this staff's deals) -->
    <div style="display:flex; flex-wrap:wrap; gap:16px; margin-bottom:20px;">
        <div class="card" style="flex:1; min-width:200px; border-radius:12px; padding:18px; display:flex; align-items:center; gap:14px; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <div style="width:46px; height:46px; border-radius:12px; background:#dcfce7; color:#166534; display:flex; justify-content:center; align-items:center; font-size:22px; font-weight:bold; flex-shrink:0;">%</div>
            <div>
                <h4 style="margin:0; font-size:18px; font-weight:700; color:#111827;">PKR {{ number_format($myCommissionTotal, 2) }}</h4>
                <p style="margin:0; font-size:13px; color:#6b7280;">My Total Commission</p>
            </div>
        </div>
        <div class="card" style="flex:1; min-width:200px; border-radius:12px; padding:18px; display:flex; align-items:center; gap:14px; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <div style="width:46px; height:46px; border-radius:12px; background:#dbeafe; color:#1d4ed8; display:flex; justify-content:center; align-items:center; font-size:20px; font-weight:bold; flex-shrink:0;">&#10003;</div>
            <div>
                <h4 style="margin:0; font-size:18px; font-weight:700; color:#111827;">PKR {{ number_format($myCommissionPaid, 2) }}</h4>
                <p style="margin:0; font-size:13px; color:#6b7280;">Received (Paid)</p>
            </div>
        </div>
        <div class="card" style="flex:1; min-width:200px; border-radius:12px; padding:18px; display:flex; align-items:center; gap:14px; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <div style="width:46px; height:46px; border-radius:12px; background:#fef3c7; color:#b45309; display:flex; justify-content:center; align-items:center; font-size:22px; font-weight:bold; flex-shrink:0;">!</div>
            <div>
                <h4 style="margin:0; font-size:18px; font-weight:700; color:#111827;">PKR {{ number_format($myCommissionPending, 2) }}</h4>
                <p style="margin:0; font-size:13px; color:#6b7280;">Pending (To Receive)</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Date range report bar -->
    <div class="card" style="margin-bottom:20px; padding:14px 18px;">
        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:12px 22px;">
            <span style="display:inline-flex; align-items:center; gap:7px; font-weight:600; font-size:13px; color:#0369a1; background:#e0f2fe; padding:6px 12px; border-radius:20px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                {{ $isCustomRange ? '' : 'This Month · ' }}{{ \Carbon\Carbon::parse($rangeStart)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($rangeEnd)->format('d M Y') }}
            </span>

            <span style="display:inline-flex; align-items:center; gap:7px; font-size:14px;">
                <span style="color:#6b7280;">Total Records:</span>
                <strong style="color:#111827;">{{ $countTotal }}</strong>
            </span>
            <span style="display:inline-flex; align-items:center; gap:7px; font-size:14px;">
                <span style="color:#6b7280;">Due This Month:</span>
                <strong style="color:#111827;">{{ $countDue }}</strong>
            </span>
            <span style="display:inline-flex; align-items:center; gap:7px; font-size:14px;">
                <span style="width:9px; height:9px; border-radius:50%; background:#10b981; display:inline-block;"></span>
                <span style="color:#6b7280;">Paid:</span>
                <strong style="color:#059669;">{{ $countCovered }}</strong>
            </span>
            <span style="display:inline-flex; align-items:center; gap:7px; font-size:14px;">
                <span style="width:9px; height:9px; border-radius:50%; background:#f59e0b; display:inline-block;"></span>
                <span style="color:#6b7280;">Pending:</span>
                <strong style="color:#d97706;">{{ $countPending }}</strong>
            </span>
            @unless($isStaff)
            <span style="display:inline-flex; align-items:center; gap:7px; font-size:14px;">
                <span style="color:#6b7280;">Profit:</span>
                <strong style="color:#a16207;">PKR {{ number_format(($sumActualProfit ?? 0) + ($sumPendingProfit ?? 0), 2) }}</strong>
            </span>
            @endunless
            @if($isCustomRange)
            <a href="{{ route('shop.installments.index') }}" style="margin-left:auto; font-size:13px; color:#0369a1; text-decoration:none; font-weight:500;">&larr; Back to this month</a>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <h3 style="margin:0;">Installment Plans</h3>
            
            <div class="header-actions" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <input type="date" id="instStartDate" class="input input-sm" title="Start Date" value="{{ $rangeStart }}" onchange="applyInstallmentDateFilter()"/>
                <input type="date" id="instEndDate" class="input input-sm" title="End Date" value="{{ $rangeEnd }}" onchange="applyInstallmentDateFilter()"/>
                @if($isCustomRange)
                <a href="{{ route('shop.installments.index') }}" class="btn btn-sm btn-outline" title="Back to current month">This Month</a>
                @endif
                
                <input type="text" id="instSearch" class="input input-sm" placeholder="Search Order/Customer..." style="width: 200px;" onkeyup="debounceFilterInstallments()"/>
                
                <button type="button" class="btn btn-sm btn-outline inst-status-filter" data-status="paid" onclick="toggleInstStatusFilter('paid', this)">This Month Paid</button>
                <button type="button" class="btn btn-sm btn-outline inst-status-filter" data-status="unpaid" onclick="toggleInstStatusFilter('unpaid', this)">This Month Unpaid</button>
                <button type="button" class="btn btn-sm btn-primary" onclick="openNewInstallmentModal()">+ New Installment</button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Down Payment</th>
                            <th>Paid So Far</th>
                            <th>Remaining</th>
                            <th>Monthly Inst.</th>
                            @unless($isStaff)<th>Profit</th>@endunless
                            <th>Status</th>
                            <th>Next Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($installments as $installment)
                            @php
                                $totalPaid = $installment->down_payment + $installment->payments->sum('amount');
                                $remaining = $installment->total_amount - $totalPaid;
                                
                                $paymentDay = $installment->payment_day ?? 10;
                                $currentDate = now()->startOfDay();
                                $dueDate = now()->startOfMonth()->setDay(min($paymentDay, now()->daysInMonth))->startOfDay();

                                // Monthly billing begins on the plan's first due date (next month or the month after)
                                $firstDueDate = $installment->firstDueDate();
                                $notStarted = $dueDate->lt($firstDueDate);
                                if ($notStarted) {
                                    $dueDate = $firstDueDate->copy();
                                }
                                
                                $dueText = '';
                                $dueColor = '';
                                $dueSubText = '';
                                $paidThisMonth = 0;

                                // Arrears from past due months not covered by installment_payments
                                $unpaidList = $remaining > 0 ? $installment->unpaidMonths() : [];
                                $unpaidMonths = count($unpaidList);
                                $unpaidAmount = array_sum(array_column($unpaidList, 'amount'));

                                if ($installment->status === 'Refunded') {
                                    $dueText = 'Refunded';
                                    $dueColor = '#ef4444';
                                } elseif ($installment->status === 'Completed' || $remaining <= 0) {
                                    $dueText = 'Fully Paid';
                                    $dueColor = '#10b981';
                                } else {
                                    $paidThisMonth = $installment->payments->filter(function($payment) {
                                        return \Carbon\Carbon::parse($payment->payment_date)->format('Y-m') === now()->format('Y-m');
                                    })->sum('amount');
                                    
                                    if ($paidThisMonth > 0) {
                                        $dueText = 'Paid this month';
                                        $dueColor = '#10b981';
                                    } elseif ($notStarted) {
                                        $daysLeft = (int) abs($currentDate->diffInDays($dueDate));
                                        $dueText = 'Starts in ' . $daysLeft . ' day(s)';
                                        $dueColor = '#3b82f6';
                                        $dueSubText = 'First installment: ' . $firstDueDate->format('d M Y');
                                    } else {
                                        if ($currentDate->gt($dueDate)) {
                                            $daysLate = (int) abs($currentDate->diffInDays($dueDate));
                                            $dueText = $daysLate . ' day(s) late';
                                            $dueColor = '#ef4444';
                                        } elseif ($currentDate->lt($dueDate)) {
                                            $daysLeft = (int) abs($currentDate->diffInDays($dueDate));
                                            $dueText = 'Due in ' . $daysLeft . ' day(s)';
                                            $dueColor = '#3b82f6';
                                        } else {
                                            $dueText = 'Due Today';
                                            $dueColor = '#f59e0b';
                                        }
                                    }

                                    // Previous months still unpaid: show that first, keep the next-due info underneath
                                    if ($unpaidMonths > 0) {
                                        $dueSubText = $dueText;
                                        $dueText = $unpaidMonths . ' month' . ($unpaidMonths > 1 ? 's' : '') . ' installment unpaid';
                                        $dueColor = '#ef4444';
                                    }
                                }

                                $firstItem = $installment->order ? $installment->order->items->first() : null;
                                $imeiStr = $firstItem ? $firstItem->imeis : null;
                                if ($imeiStr && is_string($imeiStr) && strpos($imeiStr, '[') === 0) {
                                    $parsed = json_decode($imeiStr, true);
                                    if (is_array($parsed)) {
                                        $imeiStr = implode(', ', $parsed);
                                    }
                                }
                                $editData = [
                                    'id' => $installment->id,
                                    'customer_name' => $installment->customer->name ?? 'Unknown',
                                    'product_name' => $firstItem->product->name ?? 'Unknown Product',
                                    'imei' => $imeiStr ?: 'N/A',
                                    'actual_price' => $installment->actual_price,
                                    'interest_percentage' => $installment->interest_percentage,
                                    'total_amount' => $installment->total_amount,
                                    'down_payment' => $installment->down_payment,
                                    'months' => $installment->order->installment_months ?? 1,
                                    'payment_day' => $installment->payment_day,
                                    'start_after_months' => $installment->start_after_months ?? 1,
                                    'created_at' => $installment->created_at->format('Y-m-d'),
                                    'calculation_method' => $installment->order->installment_calculation_method ?? 'method1',
                                    'staff_id' => $installment->staff_id,
                                    'commission_percentage' => $installment->commission_percentage,
                                ];
                            @endphp
                            <tr class="installment-row" 
                                data-search="{{ strtolower(str_pad($installment->order_id, 6, '0', STR_PAD_LEFT) . ' ' . $installment->order_id . ' ' . ($installment->customer->name ?? '') . ' ' . ($installment->customer->phone ?? '')) }}"
                                data-date="{{ $installment->created_at->format('Y-m-d') }}"
                                data-month-status="{{ $paidThisMonth > 0 ? 'paid' : ($notStarted ? 'not_started' : 'unpaid') }}">
                                <td>{{ $installment->order_id }}</td>
                                <td>
                                    <div>{{ $installment->customer->name ?? 'Unknown' }}</div>
                                    @if(!empty($installment->customer->phone))
                                        <div style="font-size: 12px; color: #6b7280; margin-top: 2px;">{{ $installment->customer->phone }}</div>
                                    @endif
                                    @if($installment->staff)
                                        <div style="font-size: 11px; color: #0369a1; margin-top: 4px; display:inline-flex; align-items:center; gap:4px;">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                            By {{ $installment->staff->name }}
                                        </div>
                                    @endif
                                    @if(($installment->commission_amount ?? 0) > 0)
                                        <div style="font-size: 11px; color: #16a34a; margin-top: 3px;">
                                            Commission: PKR {{ number_format($installment->commission_amount, 2) }} ({{ rtrim(rtrim(number_format($installment->commission_percentage, 2), '0'), '.') }}%)
                                            @if($installment->commission_paid)
                                                <span class="badge badge-success" style="font-size:9px; vertical-align:middle;">Paid</span>
                                            @else
                                                <span class="badge badge-warning" style="font-size:9px; vertical-align:middle;">Unpaid</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div>PKR {{ number_format($installment->total_amount, 2) }}</div>
                                    @if($installment->interest_percentage > 0)
                                        <div style="font-size: 11px; color: #6b7280; margin-top: 2px;">Base: PKR {{ number_format($installment->actual_price, 2) }}</div>
                                        <div style="font-size: 11px; color: #6b7280;">Interest: {{ $installment->interest_percentage }}%</div>
                                    @endif
                                </td>
                                <td>PKR {{ number_format($installment->down_payment, 2) }}</td>
                                <td>PKR {{ number_format($totalPaid, 2) }}</td>
                                <td>PKR {{ number_format($remaining, 2) }}</td>
                                <td>PKR {{ number_format($installment->agreed_monthly_amount, 2) }}</td>
                                @unless($isStaff)
                                <td>
                                    <div>Act: PKR {{ number_format($installment->actual_profit ?? 0, 2) }}</div>
                                    <div style="font-size: 11px; color: #6b7280; margin-top: 2px;">Pend: PKR {{ number_format($installment->pending_profit ?? 0, 2) }}</div>
                                    @if(($installment->commission_amount ?? 0) > 0)
                                        <div style="font-size: 10px; color: #9ca3af; margin-top: 3px; border-top:1px dashed #e5e7eb; padding-top:3px;">
                                            Gross: PKR {{ number_format($installment->gross_profit ?? 0, 2) }}<br>
                                            &minus; Commission: PKR {{ number_format($installment->commission_amount, 2) }}
                                        </div>
                                    @endif
                                </td>
                                @endunless
                                <td>
                                    <span class="badge {{ $installment->status === 'Completed' ? 'badge-success' : ($installment->status === 'Refunded' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ $installment->status }}
                                    </span>
                                </td>
                                <td>
                                    <span style="color: {{ $dueColor }}; font-weight: 500;">
                                        {{ $dueText }}
                                    </span>
                                    @if($unpaidMonths > 0)
                                        <div style="font-size: 11px; color: #ef4444; margin-top: 2px;">Overdue: PKR {{ number_format($unpaidAmount, 2) }}</div>
                                    @endif
                                    @if($dueSubText)
                                        <div style="font-size: 11px; color: #6b7280; margin-top: 2px;">{{ $dueSubText }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex; gap:5px;">
                                        <a href="{{ route('shop.installments.show', $installment->id) }}" class="action-btn view" title="View / Pay">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        </a>
                                        <a href="{{ route('shop.installments.print', $installment->id) }}" class="action-btn" style="background:#fef3c7; color:#d97706;" target="_blank" title="Print Installment Details">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                        </a>
                                        @if($installment->status !== 'Refunded')
                                        <button type="button" class="action-btn edit" style="background:#e0f2fe; color:#0284c7; border:none; cursor:pointer;" data-edit='{{ json_encode($editData, JSON_HEX_APOS) }}' onclick="openEditInstallmentModal(this)" title="Edit Installment Setup">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        </button>
                                        @endif
                                        <button type="button" class="action-btn delete" style="background:#fee2e2; color:#dc2626; border:none; cursor:pointer;" onclick="deleteInstallment({{ $installment->order_id }})" title="Delete Installment Setup">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isStaff ? 10 : 11 }}" class="text-center">No installment plans found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    let filterTimeout = null;
    let currentInstStatus = null;

    function debounceFilterInstallments() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(filterInstallments, 1500); // 1.5 seconds debounce
    }

    function toggleInstStatusFilter(status, btn) {
        if (currentInstStatus === status) {
            // Uncheck
            currentInstStatus = null;
            btn.classList.remove('active');
        } else {
            // Check
            currentInstStatus = status;
            document.querySelectorAll('.inst-status-filter').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
        filterInstallments();
    }

    // Date range is applied server-side so the summary cards + covered/pending
    // counts reflect only the selected period. Reload with the chosen dates.
    function applyInstallmentDateFilter() {
        const s = document.getElementById('instStartDate').value;
        const e = document.getElementById('instEndDate').value;
        // Only reload once both ends are chosen, or both cleared.
        if ((s && !e) || (!s && e)) return;
        const params = new URLSearchParams(window.location.search);
        if (s) params.set('start_date', s); else params.delete('start_date');
        if (e) params.set('end_date', e); else params.delete('end_date');
        window.location.search = params.toString();
    }

    function filterInstallments() {
        // Date range is handled server-side (due-date based); here we only do the
        // live search box and the This-Month status toggle on the shown rows.
        const search = document.getElementById('instSearch').value.toLowerCase();
        const rows = document.querySelectorAll('.installment-row');

        rows.forEach(row => {
            const rowSearch = row.getAttribute('data-search');
            const rowStatus = row.getAttribute('data-month-status');

            let matchSearch = search === '' || rowSearch.includes(search);
            let matchStatus = currentInstStatus === null || rowStatus === currentInstStatus;

            if (matchSearch && matchStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    function deleteInstallment(orderId) {
        confirmDelete('Are you sure you want to cancel/delete this installment setup? This will also delete the associated order and return the item to stock.', () => {
            api(`/shop/api/orders/${orderId}`, 'DELETE')
                .then(res => {
                    toast('Installment setup deleted successfully', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                })
                .catch(err => toast(err.message || 'Error deleting installment', 'danger'));
        });
    }

    let instCustSelect, instProdSelect, instStockSelect;

    // New Installment Modal Logic
    function openNewInstallmentModal() {
        const customers = store.get('customers', []);
        const products = store.get('products', []);
        
        const custSelect = document.getElementById('newInstCustomer');
        custSelect.innerHTML = '<option value="">Select Customer</option>' + 
            customers.map(c => `<option value="${c.id}">${c.name} (${c.phone || ''})</option>`).join('');
            
        const prodSelect = document.getElementById('newInstProduct');
        prodSelect.innerHTML = '<option value="">Select Product</option>' + 
            products.map(p => `<option value="${p.id}" data-price="${p.sale}" data-type="${p.type}" data-custom="${p.code || ''} ${p.barcode || ''}">${p.code ? '[' + p.code + '] ' : ''}${p.name} - PKR ${p.sale}</option>`).join('');

        if (instCustSelect) instCustSelect.destroy();
        if (instProdSelect) instProdSelect.destroy();
        if (instStockSelect) { instStockSelect.destroy(); instStockSelect = null; }

        instCustSelect = new TomSelect("#newInstCustomer", {
            create: false,
            sortField: { field: "text", direction: "asc" }
        });

        instProdSelect = new TomSelect("#newInstProduct", {
            create: false,
            searchField: ['text', 'custom'],
            sortField: { field: "text", direction: "asc" }
        });

        instProdSelect.on('change', function() {
            onNewInstProductChange();
        });

        // Reset fields
        document.getElementById('newInstStockDiv').style.display = 'none';
        document.getElementById('newInstStockUnit').innerHTML = '';
        document.getElementById('newInstBasePrice').value = '';
        document.getElementById('newInstPercentage').value = 0;
        document.getElementById('newInstTotal').value = '';
        document.getElementById('newInstAdvance').value = 0;
        document.getElementById('newInstMonths').value = 1;
        document.getElementById('newInstPaymentDay').value = 10;
        document.getElementById('newInstAssignTo').value = '';
        document.getElementById('newInstCommissionPct').value = 0;
        fillInstallmentStartSelect('newInstStartAfter', null, 10, 'auto');

        calcNewInstallment();

        document.getElementById('newInstallmentModal').classList.remove('hidden');
    }

    function closeNewInstallmentModal() {
        document.getElementById('newInstallmentModal').classList.add('hidden');
    }

    function onNewInstProductChange() {
        const prodId = document.getElementById('newInstProduct').value;
        if (!prodId) {
            document.getElementById('newInstBasePrice').value = 0;
            document.getElementById('newInstStockDiv').style.display = 'none';
            if (instStockSelect) { instStockSelect.destroy(); instStockSelect = null; }
            calcNewInstallment();
            return;
        }

        const products = store.get('products', []);
        const prod = products.find(p => p.id == prodId);
        
        const price = prod ? parseFloat(prod.sale || 0) : 0;
        document.getElementById('newInstBasePrice').value = price;
        
        // Handle Stock Units (IMEI)
        const stockSelect = document.getElementById('newInstStockUnit');
        if (prod && prod.stock_units && prod.stock_units.length > 0) {
            stockSelect.innerHTML = '<option value="">Select Unit (IMEI/Serial)</option>' + 
                prod.stock_units.filter(s => s.status === 'available').map(s => `<option value="${s.id}">${s.imeis || 'Unknown IMEI'}</option>`).join('');
            document.getElementById('newInstStockDiv').style.display = 'block';
            
            if (instStockSelect) instStockSelect.destroy();
            instStockSelect = new TomSelect("#newInstStockUnit", {
                create: false,
                sortField: { field: "text", direction: "asc" }
            });
        } else {
            stockSelect.innerHTML = '';
            document.getElementById('newInstStockDiv').style.display = 'none';
            if (instStockSelect) { instStockSelect.destroy(); instStockSelect = null; }
        }

        calcNewInstallment();
    }

    function calcNewInstallment() {
        const base = parseFloat(document.getElementById('newInstBasePrice').value || 0);
        const pct = parseFloat(document.getElementById('newInstPercentage').value || 0);
        let advance = parseFloat(document.getElementById('newInstAdvance').value || 0);
        const method = document.querySelector('input[name="newInstCalcMethod"]:checked') ? document.querySelector('input[name="newInstCalcMethod"]:checked').value : 'method1';
        let months = parseInt(document.getElementById('newInstMonths').value || 1);
        if (months < 1) {
            months = 1;
            document.getElementById('newInstMonths').value = months;
        }
        let advanceIsFirst = document.getElementById('newAdvanceIsFirst') ? document.getElementById('newAdvanceIsFirst').checked : false;

        let total = parseFloat(document.getElementById('newInstTotal').value || 0);
        
        // Calculate Total
        if (document.activeElement.id !== 'newInstTotal') {
            if (method === 'method1') {
                total = base + (base * (pct / 100));
            } else { // method2
                if (advanceIsFirst) {
                     let pctDec = pct / 100;
                     total = (base + base * pctDec) / (1 + pctDec / months);
                } else {
                     let remainingBase = base - advance;
                     if (remainingBase < 0) remainingBase = 0;
                     total = base + (remainingBase * (pct / 100));
                }
            }
            document.getElementById('newInstTotal').value = total.toFixed(2);
        } else {
            // User manually changing total, recalculate percentage
            if(base > 0 && method === 'method1') {
                let newPct = ((total - base) / base) * 100;
                document.getElementById('newInstPercentage').value = newPct.toFixed(2);
            } else if (base > 0 && method === 'method2') {
                let remainingBase = advanceIsFirst ? (base - (total / months)) : (base - advance);
                if (remainingBase > 0) {
                     let newPct = ((total - base) / remainingBase) * 100;
                     document.getElementById('newInstPercentage').value = newPct.toFixed(2);
                }
            }
        }

        if (advanceIsFirst) {
            advance = total / months;
            document.getElementById('newInstAdvance').value = advance.toFixed(2);
            document.getElementById('newInstRemaining').value = (total - advance).toFixed(2);
            document.getElementById('newInstMonthlyAmount').value = advance.toFixed(2);
        } else {
            if (advance > total) {
                advance = total;
                document.getElementById('newInstAdvance').value = advance.toFixed(2);
            }
            document.getElementById('newInstRemaining').value = (total - advance).toFixed(2);
            document.getElementById('newInstMonthlyAmount').value = ((total - advance) / months).toFixed(2);
        }

        calcNewInstCommission();
    }

    // Live preview: commission = percentage x the installment total.
    function calcNewInstCommission() {
        const preview = document.getElementById('newInstCommissionPreview');
        if (!preview) return;
        const total = parseFloat(document.getElementById('newInstTotal').value || 0);
        const base = parseFloat(document.getElementById('newInstBasePrice').value || 0);
        const profit = Math.max(0, total - base);
        const pct = parseFloat(document.getElementById('newInstCommissionPct')?.value || 0);
        preview.textContent = 'PKR ' + (profit * (pct / 100)).toFixed(2);
    }

    async function submitNewInstallment() {
        const custId = document.getElementById('newInstCustomer').value;
        const prodId = document.getElementById('newInstProduct').value;
        const stockId = document.getElementById('newInstStockUnit').value;
        
        if (!custId) return toast('Please select a customer', 'warning');
        if (!prodId) return toast('Please select a product', 'warning');
        
        const stockDivVisible = document.getElementById('newInstStockDiv').style.display === 'block';
        if (stockDivVisible && !stockId) return toast('Please select an IMEI/Unit', 'warning');

        const total = parseFloat(document.getElementById('newInstTotal').value || 0);
        const advance = parseFloat(document.getElementById('newInstAdvance').value || 0);
        const remaining = parseFloat(document.getElementById('newInstRemaining').value || 0);
        const months = parseInt(document.getElementById('newInstMonths').value || 1);
        const monthly = parseFloat(document.getElementById('newInstMonthlyAmount').value || 0);
        const payment_day = parseInt(document.getElementById('newInstPaymentDay').value || 10);
        const percentage = parseFloat(document.getElementById('newInstPercentage').value || 0);
        const base_price = parseFloat(document.getElementById('newInstBasePrice').value || 0);
        const calc_method = document.querySelector('input[name="newInstCalcMethod"]:checked') ? document.querySelector('input[name="newInstCalcMethod"]:checked').value : 'method1';

        const payload = {
            buyer_id: custId,
            subtotal: base_price,
            tax: 0,
            discount: 0,
            total: total,
            paid_amount: advance,
            due_amount: remaining,
            payment_status: advance > 0 ? 'partial' : 'unpaid',
            payment_method: 'installment',
            save_to_ledger: 0,
            is_installment: 1,
            installment_down_payment: advance,
            installment_months: months,
            installment_monthly_amount: monthly,
            installment_payment_day: payment_day,
            installment_start_after_months: parseInt(document.getElementById('newInstStartAfter').value) || null,
            installment_interest_percentage: percentage,
            installment_actual_price: base_price,
            installment_calculation_method: calc_method,
            installment_assign_staff_id: document.getElementById('newInstAssignTo')?.value || null,
            installment_commission_percentage: parseFloat(document.getElementById('newInstCommissionPct')?.value || 0),
            items: [{
                product_id: prodId,
                qty: 1,
                price: base_price,
                stock_units: stockId ? [stockId] : []
            }]
        };

        const btn = document.getElementById('btnSubmitNewInst');
        btn.disabled = true;
        btn.innerHTML = 'Processing...';

        try {
            await api('/shop/api/orders', 'POST', payload);
            toast('Installment plan created successfully!', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } catch (e) {
            toast(e.message || 'Error creating installment', 'danger');
            btn.disabled = false;
            btn.innerHTML = 'Create Installment';
        }
    }

    // Listen for new product creation to auto-select it
    document.addEventListener('productSaved', function(e) {
        const products = store.get('products', []);
        
        let newProductId = null;
        if (e.detail && e.detail.product && e.detail.product.id) {
            newProductId = e.detail.product.id;
        } else if (e.detail && e.detail.id) {
            newProductId = e.detail.id;
        } else if (products.length > 0) {
            // fallback to the most recently added product by max ID
            newProductId = products.reduce((max, p) => p.id > max.id ? p : max, products[0]).id;
        }

        if (instProdSelect) {
            instProdSelect.destroy();
        }
        
        const prodSelect = document.getElementById('newInstProduct');
        prodSelect.innerHTML = '<option value="">Select Product</option>' + 
            products.map(p => `<option value="${p.id}" data-price="${p.sale}" data-type="${p.type}" data-custom="${p.code || ''} ${p.barcode || ''}">${p.code ? '[' + p.code + '] ' : ''}${p.name} - PKR ${p.sale}</option>`).join('');
            
        instProdSelect = new TomSelect("#newInstProduct", {
            create: false,
            searchField: ['text', 'custom'],
            sortField: { field: "text", direction: "asc" }
        });

        instProdSelect.on('change', function() {
            onNewInstProductChange();
        });
        
        if (newProductId && document.getElementById('newInstallmentModal') && !document.getElementById('newInstallmentModal').classList.contains('hidden')) {
            instProdSelect.setValue(newProductId);
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const searchParam = urlParams.get('search');
        if (searchParam) {
            const searchInput = document.getElementById('instSearch');
            if (searchInput) {
                searchInput.value = searchParam;
                setTimeout(() => {
                    if (typeof filterInstallments === 'function') filterInstallments();
                    
                    // Auto-open if exactly 1 match
                    let visibleRows = Array.from(document.querySelectorAll('.installment-row')).filter(r => r.style.display !== 'none');
                    if (visibleRows.length === 1) {
                        let viewBtn = visibleRows[0].querySelector('.action-btn.view');
                        if (viewBtn && viewBtn.href) {
                            window.location.href = viewBtn.href;
                        }
                    }
                }, 100);
            }
        }
    });
</script>

@php
    $assignStaffList = \App\Models\Staff::where('user_id', auth()->id())->orderBy('name')->get(['id', 'name']);
@endphp
<!-- New Installment Modal -->
<div class="modal-overlay hidden" id="newInstallmentModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3>Add New Installment</h3>
      <button class="modal-close" onclick="closeNewInstallmentModal()">×</button>
    </div>
    <div class="modal-body" style="display: flex; flex-wrap: wrap; margin: 0 -10px;">
      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px;">
        <label>Customer</label>
        <div style="display:flex; gap:4px; align-items:flex-start;">
          <div class="tom-select-wrap">
            <select id="newInstCustomer" class="input">
              <option value="">Select Customer</option>
            </select>
          </div>
          <button class="btn btn-primary" onclick="openCustModal()" title="Add Customer" style="padding:0 12px;font-size:18px;height:42px;">+</button>
        </div>
      </div>
      
      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px;">
        <label>Product</label>
        <div style="display:flex; gap:4px; align-items:flex-start;">
          <div class="tom-select-wrap">
            <select id="newInstProduct" class="input" onchange="onNewInstProductChange()">
              <option value="">Select Product</option>
            </select>
          </div>
          <button class="btn btn-primary" onclick="editProduct()" title="Add Product" style="padding:0 12px;font-size:18px;height:42px;">+</button>
        </div>
      </div>

      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px; display: none;" id="newInstStockDiv">
        <label>Select Unit / IMEI</label>
        <select id="newInstStockUnit" class="input">
        </select>
      </div>

      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px;">
        <label>Calculation Method</label>
        <div style="display:flex; flex-direction:column; gap:8px; margin-top: 5px;">
          <label style="display:flex; align-items:center; gap:5px; cursor:pointer; font-size: 13px;">
            <input type="radio" name="newInstCalcMethod" value="method1" checked onchange="calcNewInstallment()">
            Method 1 (Total = Base + (Base * %))
          </label>
          <label style="display:flex; align-items:center; gap:5px; cursor:pointer; font-size: 13px;">
            <input type="radio" name="newInstCalcMethod" value="method2" onchange="calcNewInstallment()">
            Method 2 (Remaining = Base - Adv, Total = Base + (Remaining * %))
          </label>
        </div>
      </div>

      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Actual Price (Base)</label>
        <input type="number" id="newInstBasePrice" class="input" oninput="calcNewInstallment()">
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Interest (%)</label>
        <input type="number" id="newInstPercentage" class="input" value="0" min="0" oninput="calcNewInstallment()">
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Total Amount</label>
        <input type="number" id="newInstTotal" class="input" oninput="calcNewInstallment()">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Advance Payment (Down Payment)</label>
        <input type="number" id="newInstAdvance" class="input" value="0" oninput="calcNewInstallment()">
        <div style="margin-top: 5px; font-size: 12px;">
          <label style="display:flex; align-items:center; gap:5px; cursor:pointer; color:#4b5563;">
            <input type="checkbox" id="newAdvanceIsFirst" onchange="calcNewInstallment()" checked>
            Advance is 1st Installment (Keep Monthly Rate Fixed)
          </label>
        </div>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Remaining Amount</label>
        <input type="number" id="newInstRemaining" class="input" readonly>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Number of Months</label>
        <input type="number" id="newInstMonths" class="input" value="1" min="1" oninput="calcNewInstallment()">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Monthly Installment</label>
        <input type="number" id="newInstMonthlyAmount" class="input" readonly>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Payment Day (1-30)</label>
        <input type="number" id="newInstPaymentDay" class="input" value="10" min="1" max="30" required oninput="fillInstallmentStartSelect('newInstStartAfter', null, this.value, 'auto')">
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Installment Start</label>
        <select id="newInstStartAfter" class="input"></select>
        <small style="color:#6b7280;">First monthly installment date</small>
      </div>

      <div style="width: 100%; padding: 0 10px; margin: 5px 0 12px;">
        <div style="border-top: 1px dashed var(--border); padding-top: 12px; font-weight: 600; color: var(--text-dark); font-size: 13px;">Staff & Commission</div>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Assign To</label>
        <select id="newInstAssignTo" class="input">
          <option value="">Owner (myself)</option>
          @foreach($assignStaffList as $staff)
            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
          @endforeach
        </select>
        <small style="color:#6b7280;">Who earns the commission on this deal</small>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Commission (%)</label>
        <input type="number" id="newInstCommissionPct" class="input" value="0" min="0" step="0.01" oninput="calcNewInstCommission()">
        <small style="color:#6b7280;">Commission: <span id="newInstCommissionPreview">PKR 0.00</span> (of profit / markup)</small>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeNewInstallmentModal()">Cancel</button>
      <button class="btn btn-primary" id="btnSubmitNewInst" onclick="submitNewInstallment()">Create Installment</button>
    </div>
  </div>
</div>

<!-- Edit Installment Modal -->
<div class="modal-overlay hidden" id="editInstallmentModal">
  <div class="modal modal-lg">
    <div class="modal-header">
      <h3>Edit Installment Setup</h3>
      <button class="modal-close" onclick="closeEditInstallmentModal()">×</button>
    </div>
    <div class="modal-body" style="display: flex; flex-wrap: wrap; margin: 0 -10px;">
      <input type="hidden" id="editInstId">
      
      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px;">
        <label>Customer</label>
        <div id="editInstCustomerName" style="padding: 10px 12px; background: #f9fafb; border-radius: 8px; border: 1px solid var(--border); font-weight: 500;"></div>
      </div>
      
      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px;">
        <label>Product</label>
        <div id="editInstProductName" style="padding: 10px 12px; background: #f9fafb; border-radius: 8px; border: 1px solid var(--border); font-weight: 500;"></div>
      </div>

      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px; display: none;" id="editInstStockDiv">
        <label>Unit / IMEI</label>
        <div id="editInstImei" style="padding: 10px 12px; background: #f9fafb; border-radius: 8px; border: 1px solid var(--border); font-weight: 500;"></div>
      </div>

      <div class="form-group" style="width: 100%; padding: 0 10px; margin-bottom: 15px;">
        <label>Calculation Method</label>
        <div style="display:flex; flex-direction:column; gap:8px; margin-top: 5px;">
          <label style="display:flex; align-items:center; gap:5px; cursor:pointer; font-size: 13px;">
            <input type="radio" name="editInstCalcMethod" value="method1" checked onchange="calcEditInstallment()">
            Method 1 (Total = Base + (Base * %))
          </label>
          <label style="display:flex; align-items:center; gap:5px; cursor:pointer; font-size: 13px;">
            <input type="radio" name="editInstCalcMethod" value="method2" onchange="calcEditInstallment()">
            Method 2 (Remaining = Base - Adv, Total = Base + (Remaining * %))
          </label>
        </div>
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Actual Price (Base)</label>
        <input type="number" id="editInstBasePrice" class="input" oninput="calcEditInstallment()">
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Interest (%)</label>
        <input type="number" id="editInstPercentage" class="input" min="0" oninput="calcEditInstallment()">
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Total Amount</label>
        <input type="number" id="editInstTotal" class="input" oninput="calcEditInstallment()">
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Advance Payment (Down Payment)</label>
        <input type="number" id="editInstAdvance" class="input" readonly title="Cannot edit down payment after creation">
        <div style="margin-top: 5px; font-size: 12px;">
          <label style="display:flex; align-items:center; gap:5px; cursor:pointer; color:#4b5563;">
            <input type="checkbox" id="editAdvanceIsFirst" onchange="calcEditInstallment()" checked>
            Advance is 1st Installment
          </label>
        </div>
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Remaining Amount</label>
        <input type="number" id="editInstRemaining" class="input" readonly>
      </div>

      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Number of Months</label>
        <input type="number" id="editInstMonths" class="input" min="1" oninput="calcEditInstallment()">
      </div>

      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Monthly Installment</label>
        <input type="number" id="editInstMonthlyAmount" class="input" readonly>
      </div>
      
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Payment Day (1-30)</label>
        <input type="number" id="editInstPaymentDay" class="input" min="1" max="31" oninput="fillInstallmentStartSelect('editInstStartAfter', document.getElementById('editInstCreatedAt').value, this.value, document.getElementById('editInstStartAfter').value)">
      </div>
      <input type="hidden" id="editInstCreatedAt">
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Installment Start</label>
        <select id="editInstStartAfter" class="input"></select>
        <small style="color:#6b7280;">First monthly installment date (counted from the plan date)</small>
      </div>

      <div style="width: 100%; padding: 0 10px; margin: 5px 0 12px;">
        <div style="border-top: 1px dashed var(--border); padding-top: 12px; font-weight: 600; color: var(--text-dark); font-size: 13px;">Staff & Commission</div>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Assign To</label>
        <select id="editInstAssignTo" class="input">
          <option value="">Owner (myself)</option>
          @foreach($assignStaffList as $staff)
            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
          @endforeach
        </select>
        <small style="color:#6b7280;">Who earns the commission on this deal</small>
      </div>
      <div class="form-group" style="width: 50%; padding: 0 10px; margin-bottom: 15px;">
        <label>Commission (%)</label>
        <input type="number" id="editInstCommissionPct" class="input" value="0" min="0" step="0.01" oninput="calcEditInstCommission()">
        <small style="color:#6b7280;">Commission: <span id="editInstCommissionPreview">PKR 0.00</span> (of profit / markup)</small>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeEditInstallmentModal()">Cancel</button>
      <button class="btn btn-primary" id="btnSubmitEditInst" onclick="submitEditInstallment()">Save Changes</button>
    </div>
  </div>
</div>

<script>
    function openEditInstallmentModal(btn) {
        const data = JSON.parse(btn.getAttribute('data-edit'));
        document.getElementById('editInstId').value = data.id;
        document.getElementById('editInstCustomerName').textContent = data.customer_name;
        document.getElementById('editInstProductName').textContent = data.product_name;
        
        if (data.imei && data.imei !== 'N/A' && data.imei !== '[]' && data.imei !== 'null') {
            document.getElementById('editInstImei').textContent = data.imei;
            document.getElementById('editInstStockDiv').style.display = 'block';
        } else {
            document.getElementById('editInstStockDiv').style.display = 'none';
        }

        document.getElementById('editInstBasePrice').value = data.actual_price;
        document.getElementById('editInstPercentage').value = data.interest_percentage;
        document.getElementById('editInstTotal').value = data.total_amount;
        
        const method = data.calculation_method || 'method1';
        const methodRadios = document.getElementsByName('editInstCalcMethod');
        for (let i = 0; i < methodRadios.length; i++) {
            if (methodRadios[i].value === method) {
                methodRadios[i].checked = true;
            }
        }
        document.getElementById('editInstAdvance').value = data.down_payment;
        document.getElementById('editInstMonths').value = data.months;
        document.getElementById('editInstPaymentDay').value = data.payment_day;
        document.getElementById('editInstCreatedAt').value = data.created_at;
        document.getElementById('editInstAssignTo').value = data.staff_id ? String(data.staff_id) : '';
        document.getElementById('editInstCommissionPct').value = data.commission_percentage || 0;
        fillInstallmentStartSelect('editInstStartAfter', data.created_at, data.payment_day, data.start_after_months || 1);

        calcEditInstallment();
        document.getElementById('editInstallmentModal').classList.remove('hidden');
    }

    function calcEditInstallment() {
        const base = parseFloat(document.getElementById('editInstBasePrice').value || 0);
        const pct = parseFloat(document.getElementById('editInstPercentage').value || 0);
        let advance = parseFloat(document.getElementById('editInstAdvance').value || 0);
        const method = document.querySelector('input[name="editInstCalcMethod"]:checked') ? document.querySelector('input[name="editInstCalcMethod"]:checked').value : 'method1';
        let months = parseInt(document.getElementById('editInstMonths').value || 1);
        if (months < 1) {
            months = 1;
            document.getElementById('editInstMonths').value = months;
        }
        let advanceIsFirst = document.getElementById('editAdvanceIsFirst') ? document.getElementById('editAdvanceIsFirst').checked : false;

        let total = parseFloat(document.getElementById('editInstTotal').value || 0);
        
        if (document.activeElement.id !== 'editInstTotal') {
            if (method === 'method1') {
                total = base + (base * (pct / 100));
            } else { // method2
                if (advanceIsFirst) {
                     let pctDec = pct / 100;
                     total = (base + base * pctDec) / (1 + pctDec / months);
                } else {
                     let remainingBase = base - advance;
                     if (remainingBase < 0) remainingBase = 0;
                     total = base + (remainingBase * (pct / 100));
                }
            }
            document.getElementById('editInstTotal').value = total.toFixed(2);
        } else {
            // User manually changing total, recalculate percentage
            if(base > 0 && method === 'method1') {
                let newPct = ((total - base) / base) * 100;
                document.getElementById('editInstPercentage').value = newPct.toFixed(2);
            } else if (base > 0 && method === 'method2') {
                let remainingBase = advanceIsFirst ? (base - (total / months)) : (base - advance);
                if (remainingBase > 0) {
                     let newPct = ((total - base) / remainingBase) * 100;
                     document.getElementById('editInstPercentage').value = newPct.toFixed(2);
                }
            }
        }

        if (advanceIsFirst) {
            advance = total / months;
            document.getElementById('editInstAdvance').value = advance.toFixed(2);
            document.getElementById('editInstRemaining').value = (total - advance).toFixed(2);
            document.getElementById('editInstMonthlyAmount').value = advance.toFixed(2);
        } else {
            if (advance > total) {
                advance = total;
                document.getElementById('editInstAdvance').value = advance.toFixed(2);
            }
            document.getElementById('editInstRemaining').value = (total - advance).toFixed(2);
            document.getElementById('editInstMonthlyAmount').value = ((total - advance) / months).toFixed(2);
        }

        calcEditInstCommission();
    }

    function calcEditInstCommission() {
        const preview = document.getElementById('editInstCommissionPreview');
        if (!preview) return;
        const total = parseFloat(document.getElementById('editInstTotal').value || 0);
        const base = parseFloat(document.getElementById('editInstBasePrice').value || 0);
        const profit = Math.max(0, total - base);
        const pct = parseFloat(document.getElementById('editInstCommissionPct')?.value || 0);
        preview.textContent = 'PKR ' + (profit * (pct / 100)).toFixed(2);
    }

    function closeEditInstallmentModal() {
        document.getElementById('editInstallmentModal').classList.add('hidden');
    }

    async function submitEditInstallment() {
        const id = document.getElementById('editInstId').value;
        const interest = document.getElementById('editInstPercentage').value;
        const months = document.getElementById('editInstMonths').value;
        const paymentDay = document.getElementById('editInstPaymentDay').value;
        const calc_method = document.querySelector('input[name="editInstCalcMethod"]:checked') ? document.querySelector('input[name="editInstCalcMethod"]:checked').value : 'method1';
        const total = document.getElementById('editInstTotal').value;
        const basePrice = document.getElementById('editInstBasePrice').value;

        const payload = {
            interest_percentage: interest,
            installment_months: months,
            payment_day: paymentDay,
            start_after_months: parseInt(document.getElementById('editInstStartAfter').value) || null,
            calculation_method: calc_method,
            total_amount: total,
            actual_price: basePrice,
            assign_staff_id: document.getElementById('editInstAssignTo')?.value || null,
            commission_percentage: parseFloat(document.getElementById('editInstCommissionPct')?.value || 0)
        };

        const btn = document.getElementById('btnSubmitEditInst');
        btn.disabled = true;
        btn.innerHTML = 'Saving...';

        try {
            await api(`/shop/installments/${id}`, 'PUT', payload);
            toast('Installment updated successfully!', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } catch (e) {
            toast(e.message || 'Error updating installment', 'danger');
            btn.disabled = false;
            btn.innerHTML = 'Save Changes';
        }
    }
</script>
</main>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/customers.js') }}?v={{ time() }}"></script>
<script src="{{ asset('assets/js/products.js') }}?v={{ time() }}"></script>
<script src="{{ asset('assets/js/sales.js') }}?v={{ time() }}"></script>
@endsection
