<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $todayStockIn = Stock::where('type', 'in')
            ->whereDate('created_at', today())
            ->sum('quantity');

        $totalAssetValue = Item::all()->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $lowStocks = Item::where('quantity', '<', 5)->get();

        // Chart data: stock movements for last 7 days
        $chartLabels = [];
        $chartStockIn = [];
        $chartStockOut = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->translatedFormat('D, d M');

            $chartStockIn[] = Stock::where('type', 'in')
                ->whereDate('created_at', $date)
                ->sum('quantity');

            $chartStockOut[] = Stock::where('type', 'out')
                ->whereDate('created_at', $date)
                ->sum('quantity');
        }

        // Recent activities
        $recentActivities = Stock::with('item')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalItems', 'totalCategories', 'todayStockIn',
            'totalAssetValue', 'lowStocks',
            'chartLabels', 'chartStockIn', 'chartStockOut',
            'recentActivities'
        ));
    }
}
