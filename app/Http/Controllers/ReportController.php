<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales()
    {
        $totalSales = Transaction::sum('total');
        $transactionCount = Transaction::count();
        return response()->json([
            'total_sales' => $totalSales,
            'transactions' => $transactionCount
        ]);
    }

    public function inventory()
    {
        $lowStockItems = Product::whereColumn('stock', '<=', 'min_stock')->count();
        $totalItems = Product::count();
        return response()->json([
            'low_stock_items' => $lowStockItems,
            'total_items' => $totalItems
        ]);
    }

    public function customers()
    {
        $activeCustomers = Customer::count();
        $newCustomers = Customer::where('created_at', '>=', now()->startOfMonth())->count();
        return response()->json([
            'active_customers' => $activeCustomers,
            'new_customers' => $newCustomers
        ]);
    }

    public function financial()
    {
        $revenue = Transaction::sum('total');
        // For simplicity, assume expenses are 20% of revenue
        $expenses = $revenue * 0.2;
        return response()->json([
            'revenue' => $revenue,
            'expenses' => $expenses
        ]);
    }
}