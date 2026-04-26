<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;

class DashboardController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Display the system dashboard with role-based statistics directly from Realtime Database.
     */
    public function index(Request $request)
    {
        $role = session('firebase_role');
        $isAdmin = $role === 'admin';
        $userId = session('firebase_uid');

        // Fetch Data from Realtime Database
        $sales = $this->firebase->getAllSales($isAdmin ? null : $userId);
        $expenses = $this->firebase->getAllExpenses();
        $products = $this->firebase->getAllProducts();

        // 1. Sales Calculations
        $dailySales = 0;
        $monthlySales = 0;
        $yearlySales = 0;

        // 2. Expenses Calculations
        $dailyExpense = 0;
        $monthlyExpense = 0;
        $yearlyExpense = 0;

        $today = now()->format('Y-m-d');
        $thisMonth = now()->format('Y-m');
        $thisYear = now()->format('Y');

        foreach ($sales as $sale) {
            $amount = $sale['total_price'] ?? 0;
            if (isset($sale['created_at'])) {
                $date = \Carbon\Carbon::parse($sale['created_at']);
                if ($date->format('Y-m-d') === $today) $dailySales += $amount;
                if ($date->format('Y-m') === $thisMonth) $monthlySales += $amount;
                if ($date->format('Y') === $thisYear) $yearlySales += $amount;
            }
        }

        foreach ($expenses as $exp) {
            $amount = $exp['amount'] ?? 0;
            if (isset($exp['created_at'])) {
                $date = \Carbon\Carbon::parse($exp['created_at']);
                if ($date->format('Y-m-d') === $today) $dailyExpense += $amount;
                if ($date->format('Y-m') === $thisMonth) $monthlyExpense += $amount;
                if ($date->format('Y') === $thisYear) $yearlyExpense += $amount;
            }
        }

        // 3. Food Expenses (Category = 'Food')
        $dailyFood = 0;
        $monthlyFood = 0;
        $foodLimit = 10000;
        $foodAlert = false;

        foreach ($expenses as $exp) {
            $amount = $exp['amount'] ?? 0;
            $category = $exp['category'] ?? 'Other';
            if ($category === 'Food' && isset($exp['created_at'])) {
                $date = \Carbon\Carbon::parse($exp['created_at']);
                if ($date->format('Y-m-d') === $today) $dailyFood += $amount;
                if ($date->format('Y-m') === $thisMonth) $monthlyFood += $amount;
            }
        }

        if ($dailyFood > $foodLimit) {
            $foodAlert = true;
        }

        // 4. Profit Calculations (Profit = Sales - Expenses)
        $dailyProfit = $dailySales - $dailyExpense;
        $monthlyProfit = $monthlySales - $monthlyExpense;
        $yearlyProfit = $yearlySales - $yearlyExpense;

        // Inventory
        $totalProducts = count($products);
        $lowStock = [];
        foreach ($products as $product) {
            if (isset($product['stock']) && $product['stock'] < 10) {
                $lowStock[] = $product;
            }
        }

        $latestSales = array_slice($sales, 0, 10);
        $latestExpenses = array_slice($expenses, 0, 10);

        return view('dashboard', [
            'isAdmin' => $isAdmin,
            'dailySales' => $dailySales,
            'monthlySales' => $monthlySales,
            'yearlySales' => $yearlySales,
            'dailyExpense' => $dailyExpense,
            'monthlyExpense' => $monthlyExpense,
            'yearlyExpense' => $yearlyExpense,
            'dailyProfit' => $dailyProfit,
            'monthlyProfit' => $monthlyProfit,
            'yearlyProfit' => $yearlyProfit,
            'dailyFood' => $dailyFood,
            'monthlyFood' => $monthlyFood,
            'foodAlert' => $foodAlert,
            'totalProducts' => $totalProducts,
            'lowStock' => $lowStock,
            'latestSales' => $latestSales,
            'latestExpenses' => $latestExpenses,
        ]);
    }

    /**
     * API Endpoint for real-time dashboard updates (optional, simplified).
     */
    public function stats()
    {
        $role = session('firebase_role');
        $isAdmin = $role === 'admin';
        $userId = session('firebase_uid');

        $sales = $this->firebase->getAllSales($isAdmin ? null : $userId);

        $totalSales = 0;
        $totalProfit = 0;
        $dailySales = 0;
        $today = now()->startOfDay();

        foreach ($sales as $sale) {
            $totalSales += $sale['total_price'] ?? 0;
            $totalProfit += $sale['profit'] ?? 0;
            if (isset($sale['created_at'])) {
                if (\Carbon\Carbon::parse($sale['created_at'])->gte($today)) {
                    $dailySales += $sale['total_price'] ?? 0;
                }
            }
        }

        return response()->json([
            'totalSales' => number_format($totalSales),
            'totalProfit' => number_format($totalProfit),
            'dailySales' => number_format($dailySales)
        ]);
    }
}
