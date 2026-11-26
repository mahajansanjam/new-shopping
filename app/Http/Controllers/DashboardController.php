<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $customersCount = Customer::count();
        $leadsCount = Lead::count();
        $totalCustomers = max($customersCount, $leadsCount);

        $custKhata = (float) Customer::sum('current_balance');
        $leadKhata = (float) Lead::where('status', '!=', 'Completed')->sum('expected_amount');
        $totalKhataBalance = $custKhata > 0 ? $custKhata : $leadKhata;

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $sevenDaysAgo = Carbon::today()->subDays(6);

        $todayStats = Order::whereDate('created_at', $today)
            ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue, COUNT(*) as count')
            ->first();
        $todayRevenue = (float) ($todayStats->revenue ?? 0);
        $todayOrders = (int) ($todayStats->count ?? 0);

        $yesterdayStats = Order::whereDate('created_at', $yesterday)
            ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue, COUNT(*) as count')
            ->first();
        $yesterdayRevenue = (float) ($yesterdayStats->revenue ?? 0);
        $yesterdayOrders = (int) ($yesterdayStats->count ?? 0);

        $weekStats = Order::where('created_at', '>=', $sevenDaysAgo->startOfDay())
            ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue, COUNT(*) as count')
            ->first();
        $weekRevenue = (float) ($weekStats->revenue ?? 0);
        $weekOrders = (int) ($weekStats->count ?? 0);

        $monthStats = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->selectRaw('COALESCE(SUM(total_amount), 0) as revenue, COUNT(*) as count')
            ->first();
        $monthRevenue = (float) ($monthStats->revenue ?? 0);
        $monthOrders = (int) ($monthStats->count ?? 0);

        $totalOrders = Order::count();
        $totalRevenue = (float) Order::sum('total_amount');
        $avgBillValue = $totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0;

        $salesGrowthPercent = 0;
        if ($yesterdayRevenue > 0) {
            $salesGrowthPercent = round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1);
        }

        // Rolling 7-day chart map
        $daysMap = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $key = $d->format('Y-m-d');
            $label = $i === 0 ? 'Today' : ($i === 1 ? 'Yesterday' : $d->format('D, j M'));
            $daysMap[$key] = [
                'label' => $label,
                'sales' => 0.0,
                'orders' => 0,
            ];
        }

        $chartRows = Order::where('created_at', '>=', Carbon::today()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as order_date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get();

        foreach ($chartRows as $row) {
            if (isset($daysMap[$row->order_date])) {
                $daysMap[$row->order_date]['sales'] = (float) $row->total;
                $daysMap[$row->order_date]['orders'] = (int) $row->count;
            }
        }

        $chartLabels = array_column(array_values($daysMap), 'label');
        $chartSales = array_column(array_values($daysMap), 'sales');
        $chartOrders = array_column(array_values($daysMap), 'orders');

        $maxDaySale = 0;
        $bestDayName = 'Today';
        foreach ($daysMap as $dInfo) {
            if ($dInfo['sales'] > $maxDaySale) {
                $maxDaySale = $dInfo['sales'];
                $bestDayName = $dInfo['label'];
            }
        }

        $paymentSplit = Order::selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        $lowStockCount = Product::where('stock_qty', '<=', 10)->count();
        $categories = Product::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get();

        $catLabels = $categories->pluck('category')->toArray();
        $catCounts = $categories->pluck('count')->map(fn ($v) => (int) $v)->toArray();

        if (empty($catLabels)) {
            $catLabels = ['Flours & Grains', 'Oils & Ghee', 'Dals & Spices', 'Beverages & Dairy'];
            $catCounts = [6, 4, 7, 5];
        }

        $recentOrders = Order::orderByDesc('id')->limit(6)->get();

        $recentCustomers = Customer::orderByDesc('id')->limit(5)->get();
        if ($recentCustomers->isEmpty()) {
            $recentCustomers = Lead::orderByDesc('id')->limit(5)->get()->map(function ($lead) {
                return (object) [
                    'name' => $lead->customer_name,
                    'phone' => $lead->phone,
                    'ration_preferences' => $lead->product_interest,
                    'current_balance' => $lead->expected_amount,
                    'status' => $lead->status,
                ];
            });
        }

        $productList = Product::orderBy('stock_qty', 'asc')->limit(6)->get();

        return view('dashboard', compact(
            'totalCustomers',
            'totalKhataBalance',
            'todayRevenue',
            'todayOrders',
            'yesterdayRevenue',
            'yesterdayOrders',
            'weekRevenue',
            'weekOrders',
            'monthRevenue',
            'monthOrders',
            'totalOrders',
            'avgBillValue',
            'salesGrowthPercent',
            'chartLabels',
            'chartSales',
            'chartOrders',
            'maxDaySale',
            'bestDayName',
            'paymentSplit',
            'lowStockCount',
            'catLabels',
            'catCounts',
            'recentOrders',
            'recentCustomers',
            'productList'
        ));
    }
}
