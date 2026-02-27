<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Return transaction metrics grouped by the requested period.
     * Query parameter: period=daily|weekly|monthly
     */
    public function transactionMetrics(Request $request)
    {
        $period = $request->query('period', 'monthly');

        $query = Transaction::query();

        // apply optional relationship filters
        if ($request->filled('buyer_id')) {
            $query->where('buyer_id', $request->query('buyer_id'));
        }
        if ($request->filled('seller_id')) {
            $query->where('seller_id', $request->query('seller_id'));
        }
        if ($request->filled('item_id')) {
            $query->where('item_id', $request->query('item_id'));
        }

        if ($period === 'daily') {
            $query->select([DB::raw('DATE(created_at) as period'), DB::raw('count(*) as count'), DB::raw('sum(price * quantity) as volume')])
                  ->groupBy(DB::raw('DATE(created_at)'));
        } elseif ($period === 'weekly') {
            $query->select([DB::raw('YEAR(created_at) as year'), DB::raw('WEEK(created_at) as week'), DB::raw('count(*) as count'), DB::raw('sum(price * quantity) as volume')])
                  ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('WEEK(created_at)'));
        } else {
            // default monthly
            $query->select([DB::raw('YEAR(created_at) as year'), DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as count'), DB::raw('sum(price * quantity) as volume')])
                  ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('MONTH(created_at)'));
        }

        return $query->get();
    }

    /**
     * Return top N trending items by number of transactions or volume.
     * Query params: period, limit, by=count|volume
     */
    public function trendingItems(Request $request)
    {
        $period = $request->query('period');
        $limit = (int) $request->query('limit', 10);
        $by = $request->query('by', 'count');

        $query = Transaction::query();
        if ($period) {
            $query->period($period);
        }

        $selects = ['item_id', DB::raw('count(*) as count'), DB::raw('sum(price * quantity) as volume')];
        $query->select($selects)
              ->groupBy('item_id')
              ->orderBy($by === 'volume' ? 'volume' : 'count', 'desc')
              ->limit($limit);

        $items = $query->get()->map(function ($row) {
            $obj = $row->toArray();
            $obj['item'] = Item::find($row->item_id);
            return $obj;
        });

        return $items;
    }

    /**
     * Activity for a user as buyer or seller.
     * query param: role=buyer|seller, period
     */
    public function userActivity(User $user, Request $request)
    {
        $role = $request->query('role', 'buyer');
        $period = $request->query('period');

        $relation = $role === 'seller' ? 'sales' : 'purchases';

        $query = $user->$relation()->with(['buyer', 'seller', 'item']);
        if ($period) {
            $query->period($period);
        }

        return $query->get();
    }

    public function buyerSellers($buyerId)
    {
        return Transaction::where('buyer_id', $buyerId)
            ->select(['seller_id', DB::raw('count(*) as transactions')])
            ->groupBy('seller_id')
            ->with('seller')
            ->get();
    }

    public function sellerBuyers($sellerId)
    {
        return Transaction::where('seller_id', $sellerId)
            ->select(['buyer_id', DB::raw('count(*) as transactions')])
            ->groupBy('buyer_id')
            ->with('buyer')
            ->get();
    }

    public function itemParticipants($itemId)
    {
        $buyers = Transaction::where('item_id', $itemId)
            ->select(['buyer_id', DB::raw('count(*) as transactions')])
            ->groupBy('buyer_id')
            ->with('buyer')
            ->get();

        $sellers = Transaction::where('item_id', $itemId)
            ->select(['seller_id', DB::raw('count(*) as transactions')])
            ->groupBy('seller_id')
            ->with('seller')
            ->get();

        return compact('buyers', 'sellers');
    }

    /**
     * Paginated user list with transaction counts, usable as a metrics endpoint.
     * Query parameters: limit (per page), page
     */
    public function users(Request $request)
    {
        $perPage = (int) $request->query('limit', 20);

        return User::withCount(['purchases', 'sales'])->paginate($perPage);
    }
}
