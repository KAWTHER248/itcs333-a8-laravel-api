<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    
    public function index()
    {
        $items = Item::all();

        return response()->json([
            'data' => $items
        ], 200);
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $item = Item::create($validated);

        return response()->json($item, 201);
    }

    
    public function show(string $id)
    {
        $item = Item::findOrFail($id);

        return response()->json($item, 200);
    }

    
    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $item->update($validated);

        return response()->json($item, 200);
    }

    
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);

        $item->delete();

        return response()->json([
            'message' => 'Item deleted successfully'
        ], 200);
    }
}
