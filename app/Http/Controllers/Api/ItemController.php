<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        return Item::paginate(20);
    }

    public function show(Item $item)
    {
        return $item;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_code' => 'required|string|unique:items,item_code',
            'item_name' => 'required|string',
            'minimum_price' => 'required|integer|min:0',
            'maximum_price' => 'required|integer|min:0|gte:minimum_price',
        ]);

        $item = Item::create($data);
        return response()->json($item, 201);
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'item_code' => "sometimes|string|unique:items,item_code,{$item->id}",
            'item_name' => 'sometimes|string',
            'minimum_price' => 'sometimes|integer|min:0',
            'maximum_price' => 'sometimes|integer|min:0|gte:minimum_price',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return response()->noContent();
    }
}
