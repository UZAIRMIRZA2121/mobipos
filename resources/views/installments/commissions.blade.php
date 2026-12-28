@extends('layouts.app')

@section('content')
<main class="page-content">
<div class="page" id="page-commissions" style="padding: 20px; overflow-y: auto;">

    <div style="display:flex; flex-wrap:wrap; gap:15px; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 style="margin:0;">Staff Commissions</h2>
            <p style="margin:4px 0 0; color:#6b7280; font-size:13px;">Commission earned per staff on installment deals{{ $isRange ? ' ('.$startDate.' to '.$endDate.')' : ' (all time)' }}</p>
        </div>
        <form method="GET" action="{{ route('shop.commissions') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
            <div class="form-group" style="margin:0;">
                <label style="font-size:12px; margin-bottom:4px;">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="input" style="height:38px;">
            </div>
            <div class="form-group" style="margin:0;">
                <label style="font-size:12px; margin-bottom:4px;">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="input" style="height:38px;">
            </div>
            <button type="submit" class="btn btn-primary" style="height:38px;">Apply</button>
            @if($isRange)
                <a href="{{ route('shop.commissions') }}" class="btn btn-ghost" style="height:38px;">Clear</a>
            @endif
        </form>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:10px 16px; border-radius:8px; margin-bottom:16px; font-size:14px;">{{ session('success') }}</div>
    @endif

    <!-- Grand totals: earned / paid out / pending to staff -->
    <div style="display:flex; flex-wrap:wrap; gap:16px; margin-bottom:24px;">
        <div class="card" style="flex:1; min-width:200px; border-radius:12px; padding:20px; display:flex; align-items:center; gap:15px; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <div style="width:50px; height:50px; border-radius:12px; background:#dcfce7; color:#166534; display:flex; justify-content:center; align-items:center; font-size:24px; font-weight:bold; flex-shrink:0;">%</div>
            <div>
                <h4 style="margin:0; font-size:20px; font-weight:700; color:#111827;">PKR {{ number_format($grandTotal, 2) }}</h4>
                <p style="margin:0; font-size:13px; color:#6b7280;">Total Commission{{ $isRange ? ' (This Period)' : '' }}</p>
            </div>
        </div>
        <div class="card" style="flex:1; min-width:200px; border-radius:12px; padding:20px; display:flex; align-items:center; gap:15px; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <div style="width:50px; height:50px; border-radius:12px; background:#dbeafe; color:#1d4ed8; display:flex; justify-content:center; align-items:center; font-size:22px; font-weight:bold; flex-shrink:0;">&#10003;</div>
            <div>
                <h4 style="margin:0; font-size:20px; font-weight:700; color:#111827;">PKR {{ number_format($grandPaid, 2) }}</h4>
                <p style="margin:0; font-size:13px; color:#6b7280;">Paid to Staff</p>
            </div>
        </div>
        <div class="card" style="flex:1; min-width:200px; border-radius:12px; padding:20px; display:flex; align-items:center; gap:15px; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <div style="width:50px; height:50px; border-radius:12px; background:#fef3c7; color:#b45309; display:flex; justify-content:center; align-items:center; font-size:24px; font-weight:bold; flex-shrink:0;">!</div>
            <div>
                <h4 style="margin:0; font-size:20px; font-weight:700; color:#111827;">PKR {{ number_format($grandPending, 2) }}</h4>
                <p style="margin:0; font-size:13px; color:#6b7280;">Pending to Staff</p>
            </div>
        </div>
    </div>

    @forelse($groups as $g)
        <div class="card" style="border-radius:12px; padding:0; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05); margin-bottom:20px; overflow:hidden;">
            <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; padding:16px 20px; background:#f9fafb; border-bottom:1px solid var(--border);">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:38px; height:38px; border-radius:50%; background:#e0f2fe; color:#0369a1; display:flex; align-items:center; justify-content:center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </div>
                    <div>
                        <div style="font-weight:700; color:#111827;">{{ $g['staff_name'] }}</div>
                        <div style="font-size:12px; color:#6b7280;">{{ $g['count'] }} installment(s) · Sales PKR {{ number_format($g['total_sales'], 2) }}</div>
                    </div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:18px; font-weight:700; color:#16a34a;">PKR {{ number_format($g['total_commission'], 2) }}</div>
                    <div style="font-size:12px; color:#6b7280;">
                        <span style="color:#1d4ed8;">Paid: PKR {{ number_format($g['paid_commission'], 2) }}</span>
                        &nbsp;·&nbsp;
                        <span style="color:#b45309;">Pending: PKR {{ number_format($g['pending_commission'], 2) }}</span>
                    </div>
                </div>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr style="background:#fff;">
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th class="text-right">Total Amount</th>
                            <th class="text-right">Commission %</th>
                            <th class="text-right">Commission</th>
                            <th class="text-center">Payout</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($g['installments'] as $inst)
                            <tr>
                                <td><a href="{{ route('shop.installments.show', $inst->id) }}" style="color:#4f46e5;">#{{ $inst->order_id }}</a></td>
                                <td>{{ $inst->customer->name ?? 'Unknown' }}</td>
                                <td>{{ $inst->created_at->format('d M Y') }}</td>
                                <td class="text-right">PKR {{ number_format($inst->total_amount, 2) }}</td>
                                <td class="text-right">{{ rtrim(rtrim(number_format($inst->commission_percentage, 2), '0'), '.') }}%</td>
                                <td class="text-right" style="color:#16a34a; font-weight:600;">PKR {{ number_format($inst->commission_amount, 2) }}</td>
                                <td class="text-center">
                                    @if($inst->commission_paid)
                                        <span class="badge badge-success" title="{{ $inst->commission_paid_at ? $inst->commission_paid_at->format('d M Y') : '' }}">Paid</span>
                                    @else
                                        <span class="badge badge-warning">Unpaid</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('shop.commissions.togglePaid', $inst->id) }}" style="display:inline;">
                                        @csrf
                                        @if($inst->commission_paid)
                                            <button type="submit" class="btn btn-sm btn-outline" style="font-size:12px;">Mark Unpaid</button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-primary" style="font-size:12px;">Mark as Paid</button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card" style="border-radius:12px; padding:40px; text-align:center; color:#6b7280; border:none; box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            No commission records found{{ $isRange ? ' for this period' : '' }}.
        </div>
    @endforelse

</div>
</main>
@endsection
