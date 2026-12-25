<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\PurchaseOrder;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class ReportController extends Controller
{
    public function index()
    {
        return view('shop.reports');
    }

    public function generate(Request $request)
    {
        $data = $this->getReportData($request);
        return response()->json($data);
    }

    public function print(Request $request)
    {
        $data = $this->getReportData($request);
        return view('shop.report-print', $data);
    }

    private function getReportData(Request $request)
    {
        $startDate = $request->input('start_date') ?: '2000-01-01';
        $endDate = $request->input('end_date') ?: '2099-12-31';

        // Add time to cover the entire end date
        $endDateTime = $endDate . ' 23:59:59';
        $startDateTime = $startDate . ' 00:00:00';

        // 1. Total Sales (excluding refunded)
        $totalSales = Order::where('user_id', Auth::id())
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->where('payment_status', '!=', 'refunded')
            ->where('is_installment', 0)
            ->sum('total');

        // 2. Total Purchases
        $totalPurchases = PurchaseOrder::where('user_id', Auth::id())
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->sum('amount');

        // 3. Total Expenses
        $totalExpenses = Expense::where('user_id', Auth::id())
            ->whereBetween('expense_date', [$startDateTime, $endDateTime])
            ->sum('amount');

        // 4. Current Profit (Sales - Purchases - Expenses) - We won't use this old formula for the final UI
        // We will calculate Base Profit (Gross Profit) first
        
        // 5. Cost of Goods Sold (buy_price * qty of sold items)
        $totalCogs = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.user_id', Auth::id())
            ->whereBetween('orders.created_at', [$startDateTime, $endDateTime])
            ->where('orders.payment_status', '!=', 'refunded')
            ->where('orders.is_installment', 0)
            ->sum(DB::raw('order_items.buy_price * order_items.qty'));

        // 6. Base Profit (Sales - COGS)
        $netProfit = $totalSales - $totalCogs; 

        // 7. Profit After Expense (Base Profit - Expenses)
        $profit = $netProfit - $totalExpenses;

        // 7. Top Selling Products
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select('order_items.product_id', DB::raw('SUM(order_items.qty) as total_qty'), DB::raw('SUM(order_items.sell_price * order_items.qty) as total_revenue'))
            ->where('orders.user_id', Auth::id())
            ->whereBetween('orders.created_at', [$startDateTime, $endDateTime])
            ->where('orders.is_installment', 0)
            ->groupBy('order_items.product_id')
            ->orderBy('total_qty', 'desc')
            ->take(10)
            ->get();

        foreach ($topProducts as $tp) {
            $prod = DB::table('products')->where('id', $tp->product_id)->first();
            $tp->name = $prod ? $prod->name : 'Unknown';
            $tp->imei = $prod ? $prod->code : '';
        }

        // 8. Expense List (latest 10 only; the Total Expenses card still sums the full range)
        $expensesList = Expense::where('user_id', Auth::id())
            ->whereBetween('expense_date', [$startDateTime, $endDateTime])
            ->orderBy('expense_date', 'desc')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        // 9. Purchase Orders List (latest 10 only; the Total Purchases card still sums the full range)
        $purchaseOrdersList = PurchaseOrder::where('user_id', Auth::id())
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        return [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'total_sales' => $totalSales,
            'total_purchases' => $totalPurchases,
            'total_expenses' => $totalExpenses,
            'profit' => $profit,
            'net_profit' => $netProfit,
            'top_products' => $topProducts,
            'expenses_list' => $expensesList,
            'purchase_orders_list' => $purchaseOrdersList,
        ];
    }
}
