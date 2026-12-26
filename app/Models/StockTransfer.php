<?php

namespace App\Models;

use Database\Factories\StockTransferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'product',
    'source_location',
    'destination_location',
    'quantity',
    'transfer_date',
    'status',
])]
class StockTransfer extends Model
{
    /** @use HasFactory<StockTransferFactory> */
    use HasFactory;

    /**
     * Predefined warehouse, branch, and store locations.
     *
     * @var array<int, string>
     */
    public const array LOCATIONS = [
        'Main Warehouse',
        'East Warehouse',
        'North Branch',
        'South Branch',
        'City Center Store',
        'West Store',
        'Airport Outlet',
    ];

    /**
     * Allowed transfer status values.
     *
     * @var array<int, string>
     */
    public const array STATUSES = [
        'Pending',
        'In Transit',
        'Completed',
        'Cancelled',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'transfer_date' => 'date',
        ];
    }

    /**
     * Scope query results by transfer date, status, or search term.
     *
     * @param  array{transfer_date?: ?string, status?: ?string, search?: ?string}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['transfer_date'])) {
            $query->whereDate('transfer_date', $filters['transfer_date']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $term = '%'.trim((string) $filters['search']).'%';
            $query->where(function (Builder $subQuery) use ($term): void {
                $subQuery->where('product', 'like', $term)
                    ->orWhere('source_location', 'like', $term)
                    ->orWhere('destination_location', 'like', $term);
            });
        }

        return $query;
    }

    /**
     * Return the Bootstrap badge utility classes for this transfer status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Pending' => 'bg-warning text-dark',
            'In Transit' => 'bg-info text-dark',
            'Completed' => 'bg-success',
            'Cancelled' => 'bg-secondary',
            default => 'bg-light text-dark border',
        };
    }
}
