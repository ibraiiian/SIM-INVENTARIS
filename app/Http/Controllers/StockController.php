<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Item;
use App\Http\Requests\StoreStockRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('item.category')->latest()->paginate(15);
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        $items = Item::all();
        return view('stocks.create', compact('items'));
    }

    public function store(StoreStockRequest $request)
    {
        try {
            DB::beginTransaction();

            // Additional logic for Out transactions
            if ($request->type === 'out') {
                $totalIn = Stock::where('item_id', $request->item_id)->where('type', 'in')->sum('quantity');
                $totalOut = Stock::where('item_id', $request->item_id)->where('type', 'out')->sum('quantity');
                $availableStock = $totalIn - $totalOut;

                if ($request->quantity > $availableStock) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok tidak cukup! Sisa stok yang tersedia saat ini hanya: {$availableStock} unit."
                    ]);
                }
            }

            Stock::create($request->validated());

            DB::commit();

            return redirect()->route('stocks.index')->with('success', 'Transaksi stok berhasil disimpan.');

        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e; // Larvel will handle redirection and passing $errors back
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memproses stok: ' . $e->getMessage());
        }
    }

    public function show(Stock $stock)
    {
        // View single transaction if needed
        return view('stocks.show', compact('stock'));
    }
}
