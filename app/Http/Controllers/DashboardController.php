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

        return view('dashboard', compact('totalItems', 'totalCategories', 'todayStockIn'));
    }
}
