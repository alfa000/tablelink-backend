<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     * Supports filtering by buyer, seller, item and period (daily/weekly/monthly).
     */
    public function index(Request $request)
    {
        $query = Transaction::query();

        // accept either buyer or buyer_id etc.
        if ($request->filled('buyer') || $request->filled('buyer_id')) {
            $buyer = $request->query('buyer', $request->query('buyer_id'));
            $query->where('buyer_id', $buyer);
        }
        if ($request->filled('seller') || $request->filled('seller_id')) {
            $seller = $request->query('seller', $request->query('seller_id'));
            $query->where('seller_id', $seller);
        }
        if ($request->filled('item') || $request->filled('item_id')) {
            $item = $request->query('item', $request->query('item_id'));
            $query->where('item_id', $item);
        }

        if ($request->filled('period')) {
            $period = $request->query('period');
            $query->period($period);
        }

        // allow custom page size via limit parameter
        $perPage = $request->query('limit', 20);

        return $query->with(['buyer', 'seller', 'item'])
                     ->paginate($perPage);
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        return $transaction->load(['buyer', 'seller', 'item']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'buyer_id' => 'required|exists:users,id',
            'seller_id' => 'required|exists:users,id|different:buyer_id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|integer|min:0',
        ]);

        $transaction = Transaction::create($data);
        return response()->json($transaction, 201);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'buyer_id' => 'sometimes|exists:users,id',
            'seller_id' => 'sometimes|exists:users,id|different:buyer_id',
            'item_id' => 'sometimes|exists:items,id',
            'quantity' => 'sometimes|integer|min:1',
            'price' => 'sometimes|integer|min:0',
        ]);

        $transaction->update($data);
        return response()->json($transaction);
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->noContent();
    }
}
