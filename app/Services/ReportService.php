<?php

namespace App\Services;

use App\Models\Session;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    public function getRevenueReport($dateFrom, $dateTo)
    {
        $sessions = Session::where('status', 'closed')
            ->whereDate('closed_at', '>=', $dateFrom)
            ->whereDate('closed_at', '<=', $dateTo)
            ->get();

        $payments = Payment::whereDate('paid_at', '>=', $dateFrom)
            ->whereDate('paid_at', '<=', $dateTo)
            ->get();

        return [
            'time_revenue' => $sessions->sum('time_cost'),
            'products_revenue' => $sessions->sum('products_cost'),
            'gross_total' => $sessions->sum(fn($s) => $s->total + $s->manual_discount_amount + $s->coupon_discount_amount + $s->points_discount_amount),
            'net_total' => $sessions->sum('total'),
            'cash_total' => $payments->where('method', 'cash')->sum('amount'),
            'instapay_total' => $payments->where('method', 'instapay')->sum('amount'),
            'daily_breakdown' => $this->getDailyBreakdown($dateFrom, $dateTo)
        ];
    }

    private function getDailyBreakdown($dateFrom, $dateTo)
    {
        return Session::where('status', 'closed')
            ->whereDate('closed_at', '>=', $dateFrom)
            ->whereDate('closed_at', '<=', $dateTo)
            ->select(
                DB::raw('DATE(closed_at) as date'),
                DB::raw('SUM(time_cost) as time_revenue'),
                DB::raw('SUM(products_cost) as products_revenue'),
                DB::raw('SUM(total) as net_revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function getProfitLoss($dateFrom, $dateTo)
    {
        $revenue = $this->getRevenueReport($dateFrom, $dateTo);

        $expenses = Purchase::whereDate('purchase_date', '>=', $dateFrom)
            ->whereDate('purchase_date', '<=', $dateTo)
            ->with('expenseCategory')
            ->get();

        $cogs = $expenses->where('expense_category_id', 1)->sum('amount'); // Category 1 is 'مشروبات ومأكولات'
        $operatingExpenses = $expenses->where('expense_category_id', '!=', 1)->groupBy('expense_category_id');

        return [
            'revenue' => $revenue,
            'cogs' => $cogs,
            'operating_expenses' => $operatingExpenses,
            'total_expenses' => $expenses->sum('amount'),
            'net_profit' => $revenue['net_total'] - $expenses->sum('amount')
        ];
    }
}
