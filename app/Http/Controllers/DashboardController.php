<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Get today's statistics
        $todaySales = Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total');

        $todayTransactions = Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();

        // Get this month's statistics
        $monthSales = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->sum('total');

        $monthTransactions = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->where('status', 'completed')
            ->count();

        // Get low stock products
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // Get recent transactions
        $recentTransactions = Transaction::with(['user', 'customer'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get top selling products
        $topProducts = Product::select('products.*', DB::raw('SUM(transaction_items.quantity) as total_sold'))
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'completed')
            ->groupBy('products.id')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Get sales chart data (last 7 days)
        $salesChart = Transaction::selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->where('created_at', '>=', now()->subDays(7))
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return view('dashboard.index', compact(
            'todaySales',
            'todayTransactions',
            'monthSales',
            'monthTransactions',
            'lowStockProducts',
            'recentTransactions',
            'topProducts',
            'salesChart'
        ));
    }
}
