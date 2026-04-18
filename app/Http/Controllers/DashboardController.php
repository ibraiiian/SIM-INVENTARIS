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

        return view('dashboard', compact('totalItems', 'totalCategories', 'todayStockIn', 'totalAssetValue', 'lowStocks'));
    }
}
