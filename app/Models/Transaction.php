<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Transaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'buyer_id',
        'seller_id',
        'item_id',
        'quantity',
        'price',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Scopes to filter transactions by a named period.
     * Accepts daily, weekly, monthly or custom between start/end args.
     */
    public function scopePeriod($query, string $period)
    {
        switch (strtolower($period)) {
            case 'daily':
                return $query->whereDate('created_at', Carbon::today());
            case 'weekly':
                return $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            case 'monthly':
                return $query->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
            default:
                return $query;
        }
    }

    /**
     * Filter transactions between two dates (inclusive).
     * Example: Transaction::between('2026-01-01','2026-01-31')->get();
     */
    public function scopeBetween($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }
}
