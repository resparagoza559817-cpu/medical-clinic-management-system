<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Transaction;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $items = Inventory::all();
        return view('inventory.index', compact('items'));
    }

    public function storeUsage(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'inventory_id' => 'required|exists:inventories,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = Inventory::findOrFail($request->inventory_id);

        if ($item->stock_level < $request->quantity) {
            return back()->with('error', 'Insufficient stock for this procedure!');
        }

        // Logic: Resource Consumption
        $item->decrement('stock_level', $request->quantity);

        Transaction::create([
            'appointment_id' => $request->appointment_id,
            'inventory_id' => $request->inventory_id,
            'quantity_used' => $request->quantity,
        ]);

        return back()->with('success', 'Medical supplies recorded and stock updated.');
    }
}