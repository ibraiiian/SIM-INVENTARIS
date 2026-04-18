<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stock(Request $request)
    {
        $categories = Category::all();
        
        $query = Item::with('category');
        
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        $items = $query->get();
        
        // Calculate total asset value
        $grandTotal = $items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        return view('reports.stock', compact('items', 'categories', 'grandTotal'));
    }
}
